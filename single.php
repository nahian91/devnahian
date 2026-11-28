<?php
/**
 * The template for displaying all single posts
 *
 * Optimized for:
 * - Unique post views tracking
 * - Reading time
 * - Related posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Track unique post views.
	if ( function_exists( 'infinity_track_unique_post_views' ) ) {
		infinity_track_unique_post_views();
	}

	$reading_time = function_exists( 'devnahian_get_post_reading_time' )
		? devnahian_get_post_reading_time( get_the_ID() )
		: 1;
	?>

	<main id="primary" class="site-main">

		<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="post-single-content">
							<?php the_category( ', ' ); ?>
							<h4><?php the_title(); ?></h4>
							<div class="post-single-info">
								<ul class="list-inline">
									<li class="dot" aria-hidden="true"></li>
									<li>
										<?php
										printf(
											/* translators: %s: Post last modified date. */
											esc_html__( 'Updated: %s', 'devnahian' ),
											esc_html( get_the_modified_date() )
										);
										?>
									</li>
									<li class="dot" aria-hidden="true"></li>
									<li>
										<?php
										printf(
											/* translators: %d: Estimated reading time in minutes. */
											esc_html( _n( 'Reading Time: %d min', 'Reading Time: %d mins', $reading_time, 'devnahian' ) ),
											absint( $reading_time )
										);
										?>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Post Content -->
		<section class="section pt-55">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-8 mb-20">
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-single-image">
									<?php the_post_thumbnail( 'full', array( 'loading' => 'lazy' ) ); ?>
								</div>
							<?php endif; ?>

							<div class="post-single-body">
								<?php
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'devnahian' ),
										'after'  => '</div>',
									)
								);
								?>
							</div>
						</article><!-- #post-<?php the_ID(); ?> -->

						<?php
						// Related Posts via standard WP_Query (WPCS compliant & object-cached).
						$current_post_id = get_the_ID();
						$categories      = wp_get_post_categories( $current_post_id );

						if ( ! empty( $categories ) ) :
							$related_query = new WP_Query(
								array(
									'post_type'           => 'post',
									'post_status'         => 'publish',
									'category__in'        => $categories,
									'post__not_in'        => array( $current_post_id ),
									'posts_per_page'      => 4,
									'ignore_sticky_posts' => true,
									'no_found_rows'       => true,
								)
							);

							if ( $related_query->have_posts() ) :
								?>
								<div class="related-posts-section">
									<h3 class="related-posts-heading"><?php esc_html_e( 'Related Posts', 'devnahian' ); ?></h3>
									<div class="row related-posts-wrapper">
										<?php
										while ( $related_query->have_posts() ) :
											$related_query->the_post();
											$post_categories = get_the_category();
											$first_cat       = ! empty( $post_categories ) ? $post_categories[0] : null;
											?>
											<div class="col-md-6 mb-4">
												<div class="post-card">
													<div class="post-card-image">
														<a href="<?php the_permalink(); ?>">
															<?php
															if ( has_post_thumbnail() ) {
																the_post_thumbnail(
																	'medium_large',
																	array(
																		'loading' => 'lazy',
																	)
																);
															} else {
																echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/default.jpg' ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
															}
															?>
														</a>
													</div>
													<div class="post-card-content">
														<?php if ( $first_cat ) : ?>
															<a href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
																<?php echo esc_html( $first_cat->name ); ?>
															</a>
														<?php endif; ?>
														<h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
													</div>
												</div>
											</div>
											<?php
										endwhile;
										wp_reset_postdata();
										?>
									</div>
								</div>
								<?php
							endif;
						endif;
						?>
					</div>

					<div class="col-lg-4">
						<?php get_sidebar(); ?>
					</div>
				</div>
			</div>
		</section>

	</main><!-- #main -->

	<?php
endwhile;

get_footer();