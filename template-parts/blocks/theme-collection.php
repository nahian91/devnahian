<?php
/**
 * Theme Collection Block Template (SEO Optimized, No Inline CSS)
 *
 * @param array $block The block settings and attributes.
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Create id attribute allowing for custom "anchor" value.
$block_id = isset( $block['id'] ) ? 'theme-collection-' . $block['id'] : 'theme-collection-' . wp_unique_id();
if ( ! empty( $block['anchor'] ) ) {
	$block_id = sanitize_title( $block['anchor'] );
}

// Create class attribute allowing for custom "className" and "align" values.
$class_names = array( 'theme-collection' );
if ( ! empty( $block['className'] ) ) {
	$custom_classes = preg_split( '/\s+/', trim( $block['className'] ) );
	foreach ( $custom_classes as $custom_class ) {
		$class_names[] = sanitize_html_class( $custom_class );
	}
}
if ( ! empty( $block['align'] ) ) {
	$class_names[] = 'align' . sanitize_html_class( $block['align'] );
}

// Load ACF fields safely.
$has_acf             = function_exists( 'get_field' );
$image               = $has_acf ? get_field( 'image' ) : '';
$title               = $has_acf ? get_field( 'title' ) : '';
$description         = $has_acf ? get_field( 'description' ) : '';
$features            = $has_acf ? get_field( 'features' ) : array();
$demo_link_label     = $has_acf ? get_field( 'demo_link_label' ) : '';
$demo_link           = $has_acf ? get_field( 'demo_link' ) : '';
$download_link_label = $has_acf ? get_field( 'download_link_label' ) : '';
$download_link       = $has_acf ? get_field( 'download_link' ) : '';

// Resolve image URL and SEO-friendly attributes across all ACF image return formats.
$image_url  = '';
$alt_text   = '';
$title_attr = '';

if ( is_array( $image ) && ! empty( $image['url'] ) ) {
	$image_url = $image['url'];
	$alt_text  = ! empty( $image['alt'] ) ? $image['alt'] : '';
} elseif ( is_numeric( $image ) ) {
	$attachment_id = (int) $image;
	$image_url     = wp_get_attachment_image_url( $attachment_id, 'full' );
	$alt_text      = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
} elseif ( is_string( $image ) && ! empty( $image ) ) {
	$image_url     = $image;
	$attachment_id = attachment_url_to_postid( $image_url ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.attachment_url_to_postid_attachment_url_to_postid
	if ( $attachment_id ) {
		$alt_text = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	}
}

if ( ! empty( $image_url ) ) {
	if ( empty( $alt_text ) && ! empty( $title ) ) {
		$alt_text = sprintf(
			/* translators: %s: Theme title. */
			__( '%s - Learn with Abdullah Nahian', 'devnahian' ),
			$title
		);
	}

	if ( ! empty( $title ) ) {
		$title_attr = sprintf(
			/* translators: %s: Theme title. */
			__( '%s - Explore Features & Demo', 'devnahian' ),
			$title
		);
	}
}
?>

<div id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( implode( ' ', array_filter( $class_names ) ) ); ?>">

	<?php if ( ! empty( $image_url ) ) : ?>
		<img
			class="theme-collection-img"
			src="<?php echo esc_url( $image_url ); ?>"
			alt="<?php echo esc_attr( $alt_text ); ?>"
			<?php if ( ! empty( $title_attr ) ) : ?>
				title="<?php echo esc_attr( $title_attr ); ?>"
			<?php endif; ?>
			loading="lazy"
		>
	<?php endif; ?>

	<?php
	if ( ! empty( $title ) ) :
		$title_id = sanitize_title( $title );
		?>
		<h2 id="<?php echo esc_attr( $title_id ); ?>">
			<?php echo esc_html( $title ); ?>
		</h2>
	<?php endif; ?>

	<?php if ( ! empty( $description ) ) : ?>
		<p><?php echo esc_html( $description ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $features ) && is_array( $features ) ) : ?>
		<div class="theme-collection-features">
			<h3><?php esc_html_e( 'Features', 'devnahian' ); ?></h3>
			<?php foreach ( $features as $feature ) : ?>
				<?php if ( ! empty( $feature['feature_title'] ) ) : ?>
					<span><?php echo esc_html( $feature['feature_title'] ); ?></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $demo_link ) || ! empty( $download_link ) ) : ?>
		<div class="theme-collection-link">
			<?php if ( ! empty( $demo_link ) ) : ?>
				<a href="<?php echo esc_url( $demo_link ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( $demo_link_label ? $demo_link_label : __( 'Demo', 'devnahian' ) ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $download_link ) ) : ?>
				<a href="<?php echo esc_url( $download_link ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( $download_link_label ? $download_link_label : __( 'Download Now', 'devnahian' ) ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

</div>

<?php
// JSON-LD Structured Data for SEO.
if ( ! empty( $title ) ) :
	$structured_data = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'SoftwareApplication',
		'name'                => wp_strip_all_tags( $title ),
		'applicationCategory' => 'WordPress Theme',
	);

	if ( ! empty( $image_url ) ) {
		$structured_data['image'] = esc_url( $image_url );
	}

	if ( ! empty( $description ) ) {
		$structured_data['description'] = wp_strip_all_tags( $description );
	}

	if ( ! empty( $demo_link ) ) {
		$structured_data['url'] = esc_url( $demo_link );
	}

	if ( ! empty( $features ) && is_array( $features ) ) {
		$feature_list = array();
		foreach ( $features as $feature ) {
			if ( ! empty( $feature['feature_title'] ) ) {
				$feature_list[] = wp_strip_all_tags( $feature['feature_title'] );
			}
		}
		if ( ! empty( $feature_list ) ) {
			$structured_data['featureList'] = $feature_list;
		}
	}
	?>
	<script type="application/ld+json">
		<?php echo wp_json_encode( $structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT ); ?>
	</script>
<?php endif; ?>

<!-- Theme Collection Section End -->