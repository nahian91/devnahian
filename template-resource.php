<?php
/**
 * Template Name: Resources Showcase
 *
 * @package devnahian
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>'); background-size: cover; background-position: center; padding: 80px 0;">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<div class="post-single-content">
						<h4><?php the_title(); ?></h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="blog-grid py-5" style="background: #f8f9fa;">
		<div class="container">
			<div class="row">
				<?php
				$paged = max( 1, get_query_var( 'paged' ) );

				$args = array(
					'post_type'      => 'resource',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'paged'          => $paged,
					'orderby'        => 'date',
					'order'          => 'DESC',
				);

				$resources_query = new WP_Query( $args );

				if ( $resources_query->have_posts() ) :
					$has_acf = function_exists( 'get_field' );

					while ( $resources_query->have_posts() ) :
						$resources_query->the_post();

						// 1. Fetch ACF Fields safely.
						$acf_image  = $has_acf ? get_field( 'resource_image' ) : null;
						$badge      = $has_acf ? get_field( 'resource_badge' ) : '';
						$price      = ( $has_acf && get_field( 'resource_price' ) ) ? get_field( 'resource_price' ) : '0';
						$short_desc = $has_acf ? get_field( 'resource_short_description' ) : '';

						// 2. Taxonomy Fallback for Badge.
						if ( empty( $badge ) ) {
							$terms = get_the_terms( get_the_ID(), 'resource_cat' );
							$badge = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'Resource', 'devnahian' );
						}

						// 3. Image Logic: Priority to ACF Image (Array, ID, or URL), then Featured Image, then Placeholder.
						$img_url = '';
						if ( is_array( $acf_image ) && ! empty( $acf_image['url'] ) ) {
							$img_url = $acf_image['url'];
						} elseif ( is_numeric( $acf_image ) ) {
							$img_url = wp_get_attachment_image_url( (int) $acf_image, 'medium_large' );
						} elseif ( is_string( $acf_image ) && ! empty( $acf_image ) ) {
							$img_url = $acf_image;
						} elseif ( has_post_thumbnail() ) {
							$img_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
						}

						if ( empty( $img_url ) ) {
							$img_url = get_template_directory_uri() . '/assets/img/placeholder.jpg';
						}

						$excerpt_text = ! empty( $short_desc )
							? wp_trim_words( wp_strip_all_tags( $short_desc ), 12 )
							: wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 10 );
						?>
						<div class="col-lg-4 col-md-6 mb-4">
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnr-card shadow-sm h-100 bg-white rounded overflow-hidden d-flex flex-column' ); ?> style="transition: 0.3s; border: 1px solid #eee;">

								<div class="dnr-img-wrapper position-relative overflow-hidden">
									<?php if ( ! empty( $badge ) ) : ?>
										<span class="position-absolute badge bg-primary m-3 px-3 py-2" style="z-index: 2; top: 0; left: 0; border-radius: 50px;">
											<?php echo esc_html( $badge ); ?>
										</span>
									<?php endif; ?>

									<a href="<?php the_permalink(); ?>">
										<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" class="w-100" style="height: 230px; object-fit: cover; transition: 0.5s;" loading="lazy">
									</a>
								</div>

								<div class="p-4 d-flex flex-column flex-grow-1">
									<h4 class="resourcs-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h4>

									<p class="resourcs-desc">
										<?php echo esc_html( $excerpt_text ); ?>
									</p>

									<div class="resourcs-title-price mt-auto">
										<div class="price-box">
											<span><?php echo esc_html( $price ); ?></span>
										</div>
										<div class="button-box">
											<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
												<?php esc_html_e( 'View Details', 'devnahian' ); ?>
											</a>
										</div>
									</div>
								</div>

							</article>
						</div>
						<?php
					endwhile;
					?>

					<?php if ( $resources_query->max_num_pages > 1 ) : ?>
						<div class="col-12 mt-4">
							<div class="pagination-main">
								<?php
								echo wp_kses_post(
									paginate_links(
										array(
											'total'     => $resources_query->max_num_pages,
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
					wp_reset_postdata();
				else :
					?>
					<div class="col-12 text-center py-5">
						<h3><?php esc_html_e( 'No Resources Found', 'devnahian' ); ?></h3>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main><!-- #main -->

<style>
.dnr-card { transition: all 0.3s ease; }
.dnr-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1) !important; }
.dnr-card:hover img { transform: scale(1.1); }
.hover-blue:hover { color: #0d6efd !important; }
</style>

<?php
get_footer();