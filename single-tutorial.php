<?php
/**
 * The template for displaying single tutorial posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

get_header();

while ( have_posts() ) :
	the_post();

	$has_acf                     = function_exists( 'get_field' );
	$tutorial_video_id           = $has_acf ? get_field( 'tutorial_video_id' ) : '';
	$tutorial_important_links    = $has_acf ? get_field( 'tutorial_important_links' ) : array();
	$select_download             = $has_acf ? get_field( 'select_download' ) : '';
	$tutorial_download_shortcode = $has_acf ? get_field( 'tutorial_download_shortcode' ) : '';
	$tutorial_download_paid_url  = $has_acf ? get_field( 'tutorial_download_paid_url' ) : '';
	$tutorial_download_paid_text = $has_acf ? get_field( 'tutorial_download_paid_text' ) : '';

	$download_type = is_array( $select_download ) && isset( $select_download['value'] )
		? $select_download['value']
		: $select_download;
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

		<!-- post-default -->
		<section class="section">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-8 mb-20">
						<!-- Post-single -->
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-single-image">
									<?php the_post_thumbnail( 'large' ); ?>
								</div>
							<?php endif; ?>

							<div class="post-single-body">
								<?php if ( ! empty( $tutorial_video_id ) ) : ?>
									<div class="post-single-video">
										<div class="embed-responsive embed-responsive-16by9">
											<iframe class="embed-responsive-item" src="<?php echo esc_url( 'https://www.youtube.com/embed/' . rawurlencode( $tutorial_video_id ) ); ?>" title="<?php the_title_attribute(); ?>" loading="lazy" allowfullscreen></iframe>
										</div>
									</div>
								<?php endif; ?>

								<div class="post-video-links">
									<h4><?php esc_html_e( 'Important Links', 'devnahian' ); ?></h4>
									<?php
									if ( ! empty( $tutorial_important_links ) && is_array( $tutorial_important_links ) ) :
										foreach ( $tutorial_important_links as $important_link ) :
											$important_link_url   = isset( $important_link['important_link_url'] ) ? $important_link['important_link_url'] : '';
											$important_link_title = isset( $important_link['important_link_title'] ) ? $important_link['important_link_title'] : '';
											if ( ! empty( $important_link_url ) && ! empty( $important_link_title ) ) :
												?>
												<span>
													<a href="<?php echo esc_url( $important_link_url ); ?>" target="_blank" rel="noopener noreferrer">
														<?php echo esc_html( $important_link_title ); ?>
													</a>
												</span>
												<?php
											endif;
										endforeach;
									else :
										?>
										<p><?php esc_html_e( 'No important links found.', 'devnahian' ); ?></p>
									<?php endif; ?>
								</div>

								<?php if ( 'download_shortcode' === $download_type ) : ?>
									<?php if ( ! empty( $tutorial_download_shortcode ) ) : ?>
										<div class="post-video-download">
											<?php echo wp_kses_post( do_shortcode( $tutorial_download_shortcode ) ); ?>
										</div>
									<?php endif; ?>
								<?php else : ?>
									<?php if ( ! empty( $tutorial_download_paid_url ) && ! empty( $tutorial_download_paid_text ) ) : ?>
										<div class="post-video-download-btn">
											<a href="<?php echo esc_url( $tutorial_download_paid_url ); ?>" target="_blank" rel="noopener noreferrer">
												<?php echo esc_html( $tutorial_download_paid_text ); ?>
											</a>
										</div>
									<?php endif; ?>
								<?php endif; ?>

							</div>
						</article><!-- / -->
					</div>

					<div class="col-lg-4">
						<?php get_sidebar(); ?>
					</div>
				</div>
			</div>
		</section><!-- / -->

	</main><!-- #main -->

	<?php
endwhile;

get_footer();