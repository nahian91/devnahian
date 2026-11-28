<?php
/**
 * Template Name: Template Projects
 *
 * @package devnahian
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="post-single-content">
						<h4><?php the_title(); ?></h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="blog-grid">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 mt-30">
					<div class="row">
						<?php
						$paged = max( 1, get_query_var( 'paged' ) );

						$args = array(
							'post_type'      => 'project',
							'posts_per_page' => 20,
							'paged'          => $paged,
							'orderby'        => 'date',
							'order'          => 'DESC',
						);

						$projects_query = new WP_Query( $args );

						if ( $projects_query->have_posts() ) :
							while ( $projects_query->have_posts() ) :
								$projects_query->the_post();
								$project_link = function_exists( 'get_field' ) ? get_field( 'project_link' ) : '';
								?>
								<div class="col-lg-4">
									<div class="post-card">
										<?php if ( has_post_thumbnail() ) : ?>
											<div class="post-card-image">
												<div class="post-card-image-hover">
													<?php
													the_post_thumbnail(
														'medium_large',
														array(
															'loading' => 'lazy',
															'alt'     => the_title_attribute( array( 'echo' => false ) ),
														)
													);
													?>
												</div>
											</div>
										<?php endif; ?>

										<div class="post-card-content">
											<h5><?php the_title(); ?></h5>
											<?php if ( ! empty( $project_link ) ) : ?>
												<a href="<?php echo esc_url( $project_link ); ?>" target="_blank" rel="noopener noreferrer">
													<?php esc_html_e( 'Live Preview', 'devnahian' ); ?>
												</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
								<?php
							endwhile;
							?>

							<?php if ( $projects_query->max_num_pages > 1 ) : ?>
								<div class="col-12">
									<div class="pagination-main">
										<?php
										echo wp_kses_post(
											paginate_links(
												array(
													'total'     => $projects_query->max_num_pages,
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
			</div>
		</div>
	</section><!--/-->

</main><!-- #main -->

<?php
get_footer();