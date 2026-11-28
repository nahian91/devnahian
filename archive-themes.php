<?php
/**
 * Template Name: Template Theme
 *
 * @package devnahian
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="blog-grid">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<div class="breadcumb">
						<h4><?php esc_html_e( 'Themes', 'devnahian' ); ?></h4>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-8 mt-30">
					<div class="row">
						<?php
						$paged = max( 1, get_query_var( 'paged' ) );

						$args = array(
							'post_type'      => 'themes',
							'posts_per_page' => 20,
							'paged'          => $paged,
						);

						$themes_query = new WP_Query( $args );

						if ( $themes_query->have_posts() ) :
							while ( $themes_query->have_posts() ) :
								$themes_query->the_post();
								$demo_image = function_exists( 'get_field' ) ? get_field( 'demo_image' ) : null;
								?>
								<div class="col-lg-6 col-md-6">
									<div class="post-card">
										<div class="post-card-image">
											<?php
											if ( is_array( $demo_image ) && ! empty( $demo_image['ID'] ) ) {
												echo wp_get_attachment_image(
													$demo_image['ID'],
													'medium_large',
													false,
													array( 'loading' => 'lazy' )
												);
											} elseif ( is_array( $demo_image ) && ! empty( $demo_image['url'] ) ) {
												$alt_text = ! empty( $demo_image['alt'] ) ? $demo_image['alt'] : get_the_title();
												echo '<img src="' . esc_url( $demo_image['url'] ) . '" alt="' . esc_attr( $alt_text ) . '" loading="lazy">';
											} elseif ( is_numeric( $demo_image ) ) {
												echo wp_get_attachment_image(
													(int) $demo_image,
													'medium_large',
													false,
													array( 'loading' => 'lazy' )
												);
											} elseif ( is_string( $demo_image ) && ! empty( $demo_image ) ) {
												echo '<img src="' . esc_url( $demo_image ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
											} elseif ( has_post_thumbnail() ) {
												the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) );
											} else {
												echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/placeholder-image.jpg' ) . '" alt="' . esc_attr__( 'Placeholder Image', 'devnahian' ) . '" loading="lazy">';
											}
											?>
										</div>

										<div class="post-card-content">
											<?php
											$tutorial_categories = get_the_terms( get_the_ID(), 'tutorial_category' );
											if ( $tutorial_categories && ! is_wp_error( $tutorial_categories ) ) {
												$category_links = array();
												foreach ( $tutorial_categories as $category ) {
													$term_link = get_term_link( $category );
													if ( ! is_wp_error( $term_link ) ) {
														$category_links[] = '<a href="' . esc_url( $term_link ) . '">' . esc_html( $category->name ) . '</a>';
													}
												}
												if ( ! empty( $category_links ) ) {
													echo '<span class="tutorial-categories">' . wp_kses_post( implode( ', ', $category_links ) ) . '</span>';
												}
											}
											?>
											<h5>
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h5>
										</div>
									</div>
								</div>
								<?php
							endwhile;
							?>

							<?php if ( $themes_query->max_num_pages > 1 ) : ?>
								<div class="col-12">
									<div class="pagination-main">
										<?php
										echo wp_kses_post(
											paginate_links(
												array(
													'total'     => $themes_query->max_num_pages,
													'current'   => $paged,
													'prev_text' => esc_html__( 'Previous', 'devnahian' ),
													'next_text' => esc_html__( 'Next', 'devnahian' ),
												)
											)
										);
										?>
									</div>
								</div>
							<?php endif; ?>

							<?php
						else :
							get_template_part( 'template-parts/content', 'none' );
						endif;
						wp_reset_postdata();
						?>
					</div>
				</div>

				<div class="col-lg-4">
					<?php get_sidebar(); ?>
				</div>
			</div>
		</div>
	</section><!--/-->

</main><!-- #main -->

<?php
get_footer();