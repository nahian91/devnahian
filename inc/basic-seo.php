<?php
/**
 * DevNahian Full SEO Screen & Meta
 *
 * All-in-one SEO for posts, pages, products, courses, and tutor lessons.
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Calculate SEO keyword and readability metrics for a post.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function devnahian_calculate_seo_metrics( $post_id ) {
	$title          = get_post_meta( $post_id, '_dn_seo_title', true );
	$description    = get_post_meta( $post_id, '_dn_seo_description', true );
	$focus_keywords = get_post_meta( $post_id, '_dn_seo_focus_keywords', true );
	$raw_content    = get_post_field( 'post_content', $post_id );
	$content        = wp_strip_all_tags( $raw_content );
	$words_total    = str_word_count( $content );

	// Process keywords.
	$keywords    = array_filter( array_map( 'trim', explode( ',', (string) $focus_keywords ) ) );
	$scores      = array();
	$densities   = array();
	$total_score = 0;

	preg_match_all( '/<h[12][^>]*>.*?<\/h[12]>/i', $raw_content, $heading_matches );
	$headings = ! empty( $heading_matches[0] ) ? $heading_matches[0] : array();

	foreach ( $keywords as $kw ) {
		$score = 0;
		if ( ! empty( $title ) && false !== stripos( $title, $kw ) ) {
			$score += 30;
		}
		if ( ! empty( $description ) && false !== stripos( $description, $kw ) ) {
			$score += 20;
		}
		if ( false !== stripos( substr( $content, 0, 200 ), $kw ) ) {
			$score += 30;
		}
		foreach ( $headings as $heading ) {
			if ( false !== stripos( $heading, $kw ) ) {
				$score += 20;
				break;
			}
		}

		$score         = min( 100, $score );
		$scores[ $kw ] = $score;
		$total_score  += $score;

		if ( $words_total > 0 ) {
			$count            = preg_match_all( '/\b' . preg_quote( $kw, '/' ) . '\b/i', $content );
			$densities[ $kw ] = round( ( $count / $words_total ) * 100, 1 );
		} else {
			$densities[ $kw ] = 0;
		}
	}

	$overall_score = count( $scores ) ? (int) round( $total_score / count( $scores ) ) : 0;

	// Readability analysis.
	$sentences                   = preg_split( '/[.!?]+/', $content, -1, PREG_SPLIT_NO_EMPTY );
	$sentence_count              = is_array( $sentences ) ? count( $sentences ) : 0;
	$avg_words_per_sentence      = $sentence_count ? ( $words_total / $sentence_count ) : 0;
	$paragraphs                  = preg_split( '/\n+/', $content, -1, PREG_SPLIT_NO_EMPTY );
	$paragraph_count             = is_array( $paragraphs ) ? count( $paragraphs ) : 0;
	$avg_sentences_per_paragraph = $paragraph_count ? ( $sentence_count / $paragraph_count ) : 0;

	preg_match_all( '/\b(is|are|was|were|be|been|being)\s+\w+ed\b/i', $content, $passive );
	$passive_count = ! empty( $passive[0] ) ? count( $passive[0] ) : 0;

	$transitions      = array( 'however', 'therefore', 'but', 'moreover', 'consequently', 'thus', 'although', 'meanwhile', 'furthermore' );
	$transition_count = 0;
	$lower_content    = strtolower( $content );
	foreach ( $transitions as $word ) {
		$transition_count += substr_count( $lower_content, $word );
	}

	$read_score = 100;
	if ( $avg_words_per_sentence > 20 ) {
		$read_score -= 20;
	}
	if ( $avg_sentences_per_paragraph > 5 ) {
		$read_score -= 20;
	}
	if ( $passive_count > 5 ) {
		$read_score -= 20;
	}
	if ( $transition_count < 3 ) {
		$read_score -= 20;
	}
	$read_score = max( 0, $read_score );

	$combined_score = (int) round( ( $overall_score * 0.6 ) + ( $read_score * 0.4 ) );

	return array(
		'scores'         => $scores,
		'densities'      => $densities,
		'overall_score'  => $overall_score,
		'read_score'     => $read_score,
		'combined_score' => $combined_score,
		'plain_content'  => $content,
	);
}

/**
 * Helper to resolve score color.
 *
 * @param int  $score      Score value (0-100).
 * @param bool $allow_gray Whether 0 should return gray instead of red.
 * @return string
 */
function devnahian_get_seo_score_color( $score, $allow_gray = true ) {
	if ( $score >= 70 ) {
		return 'green';
	}
	if ( $score >= 40 ) {
		return 'orange';
	}
	if ( $allow_gray && 0 === $score ) {
		return 'gray';
	}
	return 'red';
}

/* ==========================================================================
   1. ADD FULL-WIDTH SEO META BOX
   ========================================================================== */

/**
 * Register the SEO Overview meta box across supported post types.
 */
function devnahian_full_seo_screen_meta_box() {
	$post_types = array( 'post', 'page', 'product', 'courses', 'tutor_lesson' );
	foreach ( $post_types as $pt ) {
		add_meta_box(
			'dn_full_seo_screen',
			esc_html__( 'SEO Overview', 'devnahian' ),
			'devnahian_full_seo_screen_html',
			$pt,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'devnahian_full_seo_screen_meta_box' );

/* ==========================================================================
   2. DISPLAY META BOX HTML
   ========================================================================== */

/**
 * Render the SEO Overview meta box UI.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_full_seo_screen_html( $post ) {
	wp_nonce_field( 'devnahian_save_seo_meta', 'devnahian_seo_nonce' );

	$title          = get_post_meta( $post->ID, '_dn_seo_title', true );
	$description    = get_post_meta( $post->ID, '_dn_seo_description', true );
	$noindex        = get_post_meta( $post->ID, '_dn_seo_noindex', true );
	$focus_keywords = get_post_meta( $post->ID, '_dn_seo_focus_keywords', true );

	$metrics        = devnahian_calculate_seo_metrics( $post->ID );
	$scores         = $metrics['scores'];
	$densities      = $metrics['densities'];
	$overall_score  = $metrics['overall_score'];
	$read_score     = $metrics['read_score'];
	$combined_score = $metrics['combined_score'];

	$keyword_color  = devnahian_get_seo_score_color( $overall_score, true );
	$read_color     = devnahian_get_seo_score_color( $read_score, true );
	$combined_color = devnahian_get_seo_score_color( $combined_score, false );

	$featured_image    = has_post_thumbnail( $post->ID ) ? get_the_post_thumbnail_url( $post->ID, 'medium' ) : '';
	$seo_title_preview = $title ? $title : get_the_title( $post->ID );
	$seo_desc_preview  = $description
		? $description
		: ( has_excerpt( $post->ID ) ? get_the_excerpt( $post->ID ) : wp_trim_words( $metrics['plain_content'], 30 ) );
	?>

	<div class="dn-full-seo" style="border:1px solid #ddd;padding:15px;background:#fafafa;">
		<h2 style="margin-top:0;"><?php esc_html_e( 'SEO Overview', 'devnahian' ); ?></h2>

		<p>
			<label for="dn_seo_title"><strong><?php esc_html_e( 'SEO Title:', 'devnahian' ); ?></strong></label><br>
			<input type="text" id="dn_seo_title" name="dn_seo_title" value="<?php echo esc_attr( $title ); ?>" style="width:100%;">
		</p>

		<p>
			<label for="dn_seo_description"><strong><?php esc_html_e( 'SEO Description:', 'devnahian' ); ?></strong></label><br>
			<textarea id="dn_seo_description" name="dn_seo_description" rows="4" style="width:100%;"><?php echo esc_textarea( $description ); ?></textarea>
		</p>

		<p>
			<label for="dn_seo_focus_keywords"><strong><?php esc_html_e( 'Focus Keywords (comma separated):', 'devnahian' ); ?></strong></label><br>
			<input type="text" id="dn_seo_focus_keywords" name="dn_seo_focus_keywords" value="<?php echo esc_attr( $focus_keywords ); ?>" style="width:100%;">
		</p>

		<?php if ( ! empty( $scores ) ) : ?>
			<h3><?php esc_html_e( 'Keyword Scores & Density', 'devnahian' ); ?></h3>
			<table style="width:100%;border-collapse:collapse;">
				<thead>
					<tr>
						<th style="border:1px solid #ccc;padding:5px;text-align:left;"><?php esc_html_e( 'Keyword', 'devnahian' ); ?></th>
						<th style="border:1px solid #ccc;padding:5px;text-align:left;"><?php esc_html_e( 'Score', 'devnahian' ); ?></th>
						<th style="border:1px solid #ccc;padding:5px;text-align:left;"><?php esc_html_e( 'Density (%)', 'devnahian' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ( $scores as $kw => $score ) :
						$kw_color = devnahian_get_seo_score_color( $score, true );
						?>
						<tr>
							<td style="border:1px solid #ccc;padding:5px;"><?php echo esc_html( $kw ); ?></td>
							<td style="border:1px solid #ccc;padding:5px;color:<?php echo esc_attr( $kw_color ); ?>;"><?php echo absint( $score ); ?>/100</td>
							<td style="border:1px solid #ccc;padding:5px;"><?php echo esc_html( $densities[ $kw ] ); ?>%</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<p>
			<strong><?php esc_html_e( 'Overall Keyword Score:', 'devnahian' ); ?></strong>
			<span style="color:<?php echo esc_attr( $keyword_color ); ?>;"><?php echo absint( $overall_score ); ?>/100</span>
		</p>
		<p>
			<strong><?php esc_html_e( 'Readability Score:', 'devnahian' ); ?></strong>
			<span style="color:<?php echo esc_attr( $read_color ); ?>;"><?php echo absint( $read_score ); ?>/100</span>
		</p>
		<p>
			<strong><?php esc_html_e( 'Combined SEO Score:', 'devnahian' ); ?></strong>
			<span style="color:<?php echo esc_attr( $combined_color ); ?>;"><?php echo absint( $combined_score ); ?>/100</span>
		</p>

		<p>
			<label>
				<input type="checkbox" name="dn_seo_noindex" value="1" <?php checked( $noindex, 1 ); ?>>
				<?php esc_html_e( 'Noindex this item?', 'devnahian' ); ?>
			</label>
		</p>

		<?php if ( $featured_image ) : ?>
			<p>
				<strong><?php esc_html_e( 'Featured Image Preview:', 'devnahian' ); ?></strong><br>
				<img src="<?php echo esc_url( $featured_image ); ?>" alt="<?php esc_attr_e( 'Featured Image Preview', 'devnahian' ); ?>" style="max-width:200px;">
			</p>
		<?php endif; ?>

		<h3><?php esc_html_e( 'Google Search Preview', 'devnahian' ); ?></h3>
		<div style="border:1px solid #ccc;padding:10px;background:#fff;">
			<p style="color:#1a0dab;font-size:18px;margin:0;"><?php echo esc_html( $seo_title_preview ); ?></p>
			<p style="color:#006621;font-size:14px;margin:0;"><?php echo esc_url( get_permalink( $post->ID ) ); ?></p>
			<p style="color:#545454;font-size:13px;margin-top:5px;"><?php echo esc_html( $seo_desc_preview ); ?></p>
		</div>
	</div>
	<?php
}

/* ==========================================================================
   3. SAVE META DATA
   ========================================================================== */

/**
 * Save SEO meta fields with nonce and permission verification.
 *
 * @param int $post_id Post ID.
 */
function devnahian_save_full_seo_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['devnahian_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_seo_nonce'] ) ), 'devnahian_save_seo_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['dn_seo_title'] ) ) {
		update_post_meta( $post_id, '_dn_seo_title', sanitize_text_field( wp_unslash( $_POST['dn_seo_title'] ) ) );
	}

	if ( isset( $_POST['dn_seo_description'] ) ) {
		update_post_meta( $post_id, '_dn_seo_description', sanitize_textarea_field( wp_unslash( $_POST['dn_seo_description'] ) ) );
	}

	if ( isset( $_POST['dn_seo_focus_keywords'] ) ) {
		update_post_meta( $post_id, '_dn_seo_focus_keywords', sanitize_text_field( wp_unslash( $_POST['dn_seo_focus_keywords'] ) ) );
	}

	$noindex = isset( $_POST['dn_seo_noindex'] ) ? 1 : 0;
	update_post_meta( $post_id, '_dn_seo_noindex', $noindex );

	// Cache combined score in post meta so admin column sorting works cleanly.
	$metrics = devnahian_calculate_seo_metrics( $post_id );
	update_post_meta( $post_id, '_dn_seo_combined_score', absint( $metrics['combined_score'] ) );
}
add_action( 'save_post', 'devnahian_save_full_seo_meta' );

/* ==========================================================================
   4. OUTPUT DOCUMENT TITLE, OPEN GRAPH & TWITTER META IN HEAD
   ========================================================================== */

/**
 * Override the document <title> when a custom SEO title is set.
 *
 * @param string $title Default document title.
 * @return string
 */
function devnahian_filter_document_title( $title ) {
	if ( is_singular() ) {
		$custom_title = get_post_meta( get_queried_object_id(), '_dn_seo_title', true );
		if ( ! empty( $custom_title ) ) {
			return $custom_title;
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'devnahian_filter_document_title', 20 );

/**
 * Output meta description, Open Graph, Twitter cards, and robots tags in wp_head.
 */
function devnahian_output_seo_meta() {
	if ( ! is_singular() ) {
		return;
	}

	$post_id      = get_queried_object_id();
	$post_obj     = get_post( $post_id );
	$title        = get_post_meta( $post_id, '_dn_seo_title', true );
	$title        = $title ? $title : get_the_title( $post_id );
	$description  = get_post_meta( $post_id, '_dn_seo_description', true );
	$description  = $description
		? $description
		: ( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_trim_words( wp_strip_all_tags( $post_obj ? $post_obj->post_content : '' ), 30 ) );
	$social_image = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
	$noindex      = get_post_meta( $post_id, '_dn_seo_noindex', true );

	if ( ! empty( $description ) ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink( $post_id ) ) . '">' . "\n";
	if ( $social_image ) {
		echo '<meta property="og:image" content="' . esc_url( $social_image ) . '">' . "\n";
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	if ( $social_image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $social_image ) . '">' . "\n";
	}

	if ( $noindex ) {
		echo '<meta name="robots" content="noindex,follow">' . "\n";
	}
}
add_action( 'wp_head', 'devnahian_output_seo_meta', 1 );

/* ==========================================================================
   5. OUTPUT JSON-LD SCHEMA
   ========================================================================== */

/**
 * Output structured JSON-LD Article schema on singular views.
 */
function devnahian_output_seo_schema() {
	if ( ! is_singular() ) {
		return;
	}

	$post_id      = get_queried_object_id();
	$post_obj     = get_post( $post_id );
	$title        = get_post_meta( $post_id, '_dn_seo_title', true );
	$title        = $title ? $title : get_the_title( $post_id );
	$description  = get_post_meta( $post_id, '_dn_seo_description', true );
	$description  = $description
		? $description
		: ( has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_trim_words( wp_strip_all_tags( $post_obj ? $post_obj->post_content : '' ), 30 ) );
	$social_image = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
	$author_name  = $post_obj ? get_the_author_meta( 'display_name', $post_obj->post_author ) : '';

	$schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => esc_url( get_permalink( $post_id ) ),
		),
		'headline'         => wp_strip_all_tags( $title ),
		'description'      => wp_strip_all_tags( $description ),
		'datePublished'    => get_the_date( DATE_W3C, $post_id ),
		'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
		'author'           => array(
			'@type' => 'Person',
			'name'  => $author_name,
		),
	);

	if ( $social_image ) {
		$schema['image'] = esc_url( $social_image );
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'devnahian_output_seo_schema', 20 );

/* ==========================================================================
   6. ADD SEO SCORE COLUMN IN ADMIN POST LIST
   ========================================================================== */

/**
 * Add SEO Score column to Posts and Pages list tables.
 *
 * @param array $columns Existing admin columns.
 * @return array
 */
function devnahian_add_seo_score_column( $columns ) {
	$columns['dn_seo_score'] = esc_html__( 'SEO Score', 'devnahian' );
	return $columns;
}
add_filter( 'manage_post_posts_columns', 'devnahian_add_seo_score_column' );
add_filter( 'manage_page_posts_columns', 'devnahian_add_seo_score_column' );

/**
 * Register SEO Score column as sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function devnahian_seo_score_column_sortable( $columns ) {
	$columns['dn_seo_score'] = 'dn_seo_score';
	return $columns;
}
add_filter( 'manage_edit-post_sortable_columns', 'devnahian_seo_score_column_sortable' );
add_filter( 'manage_edit-page_sortable_columns', 'devnahian_seo_score_column_sortable' );

/**
 * Handle sorting by SEO Score in admin post list queries.
 *
 * @param WP_Query $query Current query instance.
 */
function devnahian_sort_by_seo_score( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( 'dn_seo_score' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', '_dn_seo_combined_score' );
		$query->set( 'orderby', 'meta_value_num' );
	}
}
add_action( 'pre_get_posts', 'devnahian_sort_by_seo_score' );

/**
 * Render SEO Score badge in admin list column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function devnahian_show_seo_score_column( $column, $post_id ) {
	if ( 'dn_seo_score' === $column ) {
		$metrics        = devnahian_calculate_seo_metrics( $post_id );
		$combined_score = $metrics['combined_score'];
		$color          = devnahian_get_seo_score_color( $combined_score, false );

		echo '<span style="color:' . esc_attr( $color ) . ';font-weight:bold;">' . absint( $combined_score ) . '/100</span>';
	}
}
add_action( 'manage_post_posts_custom_column', 'devnahian_show_seo_score_column', 10, 2 );
add_action( 'manage_page_posts_custom_column', 'devnahian_show_seo_score_column', 10, 2 );