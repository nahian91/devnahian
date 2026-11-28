<?php
/**
 * The template for displaying single theme posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

get_header();

while ( have_posts() ) :
	the_post();

	$has_acf       = function_exists( 'get_field' );
	$demo_info     = $has_acf ? get_field( 'demo_info' ) : array();
	$single_demo   = $has_acf ? get_field( 'single_demo' ) : array();
	$demo_features = $has_acf ? get_field( 'demo_features' ) : array();
	$demo_faq      = $has_acf ? get_field( 'demo_faq' ) : array();
	$theme_infos   = $has_acf ? get_field( 'theme_infos' ) : array();
	$theme_price   = $has_acf ? get_field( 'theme_price' ) : '';
	?>

	<main id="primary" class="site-main">
		<section class="blog-grid">
			<div class="container single-theme-area">
				<div class="row">
					<div class="col-lg-8">
						<?php
						if ( ! empty( $demo_info ) && is_array( $demo_info ) ) :
							$demo_title       = isset( $demo_info['demo_title'] ) ? $demo_info['demo_title'] : '';
							$demo_description = isset( $demo_info['demo_description'] ) ? $demo_info['demo_description'] : '';
							$demo_image_url   = isset( $demo_info['demo_image']['url'] ) ? $demo_info['demo_image']['url'] : '';
							$demo_image_alt   = ! empty( $demo_info['demo_image']['alt'] ) ? $demo_info['demo_image']['alt'] : $demo_title;
							?>
							<div class="single-theme-info">
								<?php if ( ! empty( $demo_title ) ) : ?>
									<h4><?php echo esc_html( $demo_title ); ?></h4>
								<?php endif; ?>

								<?php if ( ! empty( $demo_description ) ) : ?>
									<p><?php echo wp_kses_post( $demo_description ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $demo_image_url ) ) : ?>
									<img src="<?php echo esc_url( $demo_image_url ); ?>" alt="<?php echo esc_attr( $demo_image_alt ); ?>" loading="lazy">
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="col-lg-4">
						<?php get_sidebar(); ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $single_demo ) && is_array( $single_demo ) ) : ?>
			<section>
				<div class="container single-theme-area">
					<div class="row">
						<div class="col-lg-12">
							<div class="single-theme-title">
								<h4><?php esc_html_e( 'Amazing Demos', 'devnahian' ); ?></h4>
							</div>
						</div>
					</div>
					<div class="row">
						<?php
						foreach ( $single_demo as $demo ) :
							$single_demo_title = isset( $demo['single_demo_title'] ) ? $demo['single_demo_title'] : '';
							$single_demo_url   = isset( $demo['single_demo_url'] ) ? $demo['single_demo_url'] : '';
							$single_demo_image = isset( $demo['single_demo_image']['url'] ) ? $demo['single_demo_image']['url'] : '';
							?>
							<div class="col-md-4">
								<div class="single-demo-box">
									<div class="single-demo"<?php echo ! empty( $single_demo_image ) ? ' style="background-image: url(\'' . esc_url( $single_demo_image ) . '\');"' : ''; ?>>
									</div>
									<div class="single-demo-content">
										<?php if ( ! empty( $single_demo_title ) ) : ?>
											<h4><?php echo esc_html( $single_demo_title ); ?></h4>
										<?php endif; ?>

										<?php if ( ! empty( $single_demo_url ) ) : ?>
											<a href="<?php echo esc_url( $single_demo_url ); ?>" target="_blank" rel="noopener noreferrer">
												<?php esc_html_e( 'View Demo', 'devnahian' ); ?>
											</a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $demo_features ) && is_array( $demo_features ) ) : ?>
			<section>
				<div class="container single-theme-area">
					<div class="row">
						<div class="col-lg-12">
							<div class="single-theme-title">
								<h4><?php esc_html_e( 'Theme Features', 'devnahian' ); ?></h4>
								<p><?php esc_html_e( 'Some of the features which you should consider when using this theme', 'devnahian' ); ?></p>
							</div>
						</div>
					</div>
					<div class="row">
						<?php
						foreach ( $demo_features as $feature ) :
							$demo_feature_title       = isset( $feature['demo_feature_title'] ) ? $feature['demo_feature_title'] : '';
							$demo_feature_description = isset( $feature['demo_feature_description'] ) ? $feature['demo_feature_description'] : '';
							?>
							<div class="col-md-4">
								<div class="single-feature">
									<?php if ( ! empty( $demo_feature_title ) ) : ?>
										<h4><?php echo esc_html( $demo_feature_title ); ?></h4>
									<?php endif; ?>

									<?php if ( ! empty( $demo_feature_description ) ) : ?>
										<p><?php echo wp_kses_post( $demo_feature_description ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section><!--/.blog-grid-->
		<?php endif; ?>
	</main><!-- #main -->

	<?php
endwhile;

get_footer();