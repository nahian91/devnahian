<?php
/**
 * Single Resource Template
 *
 * Designed for conversion: Stacked Gallery, No Tabs, Sticky Sidebar.
 *
 * @package devnahian
 */

get_header();

// Ensure Dashicons load on the frontend for logged-out visitors.
if ( ! wp_style_is( 'dashicons', 'enqueued' ) ) {
	wp_enqueue_style( 'dashicons' );
}

while ( have_posts() ) :
	the_post();

	// 1. Fetch ACF Fields safely.
	$has_acf     = function_exists( 'get_field' );
	$image       = $has_acf ? get_field( 'resource_image' ) : null;
	$badge       = $has_acf ? get_field( 'resource_badge' ) : '';
	$short_desc  = $has_acf ? get_field( 'resource_short_description' ) : '';
	$price       = ( $has_acf && get_field( 'resource_price' ) ) ? get_field( 'resource_price' ) : '0';
	$full_desc   = $has_acf ? get_field( 'resource_description' ) : '';
	$video_url   = $has_acf ? get_field( 'resource_video' ) : '';
	$gallery     = $has_acf ? get_field( 'resource_gallery' ) : array();
	$preview_url = $has_acf ? get_field( 'resource_preview' ) : '';
	$features    = $has_acf ? get_field( 'resource_features' ) : array();
	$techs       = $has_acf ? get_field( 'resource_technology' ) : array();

	// Admin Setting.
	$bkash_number = '01686195607';
	?>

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

	<main id="primary" class="site-main resource-single-layout py-5 bg-light min-vh-100">
		<div class="container">

			<div class="row g-5">
				<div class="col-lg-8">
					<?php if ( is_array( $image ) && ! empty( $image['url'] ) ) : ?>
						<div class="resource-single-content mb-4">
							<?php
							$image_alt = ! empty( $image['alt'] ) ? $image['alt'] : get_the_title();
							if ( ! empty( $image['ID'] ) ) {
								echo wp_get_attachment_image( $image['ID'], 'full', false, array( 'class' => 'img-fluid rounded-4' ) );
							} else {
								echo '<img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( $image_alt ) . '" class="img-fluid rounded-4">';
							}
							?>
						</div>
					<?php elseif ( has_post_thumbnail() ) : ?>
						<div class="resource-single-content mb-4">
							<?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid rounded-4' ) ); ?>
						</div>
					<?php endif; ?>

					<article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-5">
						<h3 class="fw-bold mb-4 border-start border-primary border-4 ps-3">
							<?php esc_html_e( 'Description', 'devnahian' ); ?>
						</h3>
						<div class="resource-entry-content fs-5">
							<?php
							if ( ! empty( $full_desc ) ) {
								echo wp_kses_post( $full_desc );
							} else {
								the_content();
							}
							?>
						</div>
					</article>

					<?php if ( ! empty( $features ) && is_array( $features ) ) : ?>
						<section class="mb-5">
							<h4 class="fw-bold mb-4"><?php esc_html_e( 'Features', 'devnahian' ); ?></h4>
							<div class="row g-3">
								<?php foreach ( $features as $feature ) : ?>
									<?php if ( ! empty( $feature['resource_feature_title'] ) ) : ?>
										<div class="col-md-6">
											<div class="resource-features d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100">
												<span class="dashicons dashicons-yes text-success me-3 fs-3" aria-hidden="true"></span>
												<span class="fw-medium"><?php echo esc_html( $feature['resource_feature_title'] ); ?></span>
											</div>
										</div>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $video_url ) ) : ?>
						<section class="mb-5">
							<h4 class="fw-bold mb-4"><?php esc_html_e( 'Video Overview', 'devnahian' ); ?></h4>
							<div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden border bg-black">
								<iframe src="<?php echo esc_url( $video_url ); ?>" title="<?php esc_attr_e( 'Resource Video Overview', 'devnahian' ); ?>" allowfullscreen></iframe>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $gallery ) && is_array( $gallery ) ) : ?>
						<section class="mb-5">
							<h4 class="fw-bold mb-4"><?php esc_html_e( 'Gallery', 'devnahian' ); ?></h4>
							<div class="resource-gallery gallery-vertical-stack d-flex flex-column gap-5">
								<?php foreach ( $gallery as $img ) : ?>
									<?php if ( is_array( $img ) && ! empty( $img['url'] ) ) : ?>
										<?php $gallery_alt = ! empty( $img['alt'] ) ? $img['alt'] : get_the_title(); ?>
										<div class="gallery-card shadow-sm rounded-4 overflow-hidden border bg-white">
											<img src="<?php echo esc_url( $img['url'] ); ?>" class="img-fluid w-100" alt="<?php echo esc_attr( $gallery_alt ); ?>" loading="lazy">
										</div>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<div class="col-lg-4">
					<div class="sticky-top" style="top: 100px; z-index: 10;">
						<div class="card feature-single-box border-0 shadow rounded-4 p-4 mb-4 bg-white">
							<div class="d-flex justify-content-between align-items-center mb-4">
								<h2 class="fw-bold mb-0"><?php echo esc_html( $price ); ?></h2>
							</div>

							<div class="d-grid gap-3">
								<button type="button" id="buyNowBtn" class="btn btn-primary btn-lg rounded-3 py-3 fw-bold shadow-sm">
									<span class="dashicons dashicons-cart me-2" aria-hidden="true"></span>
									<?php esc_html_e( 'Buy Now', 'devnahian' ); ?>
								</button>

								<?php if ( ! empty( $preview_url ) ) : ?>
									<a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark py-2 rounded-3 fw-medium">
										<?php esc_html_e( 'Live Preview ↗', 'devnahian' ); ?>
									</a>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $techs ) && is_array( $techs ) ) : ?>
								<div class="mt-4 pt-4 border-top">
									<h6 class="features-tech small fw-bold text-uppercase text-muted mb-3">
										<?php esc_html_e( 'Language Used', 'devnahian' ); ?>
									</h6>
									<div class="d-flex flex-wrap gap-2">
										<?php foreach ( $techs as $tech ) : ?>
											<?php if ( ! empty( $tech['resource_technology_title'] ) ) : ?>
												<span class="badge bg-light text-dark border fw-normal py-2 px-3">
													<?php echo esc_html( $tech['resource_technology_title'] ); ?>
												</span>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="p-3 border rounded-4 bg-white shadow-sm d-flex align-items-center">
							<div class="text-success me-3">
								<span class="dashicons dashicons-shield" style="font-size: 32px; width: 32px; height: 32px;" aria-hidden="true"></span>
							</div>
							<div>
								<div class="fw-bold small"><?php esc_html_e( 'Verified Checkout', 'devnahian' ); ?></div>
								<div class="text-muted small"><?php esc_html_e( 'Access link sent to WhatsApp.', 'devnahian' ); ?></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<div id="orderModal" class="dnr-modal-overlay" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
		<div class="dnr-modal-container shadow-lg">
			<button type="button" class="close-modal" aria-label="<?php esc_attr_e( 'Close modal', 'devnahian' ); ?>">&times;</button>

			<div id="formSection">
				<div class="text-center mb-4">
					<h5 id="orderModalTitle" class="fw-bold"><?php esc_html_e( 'Payment to bKash (Personal)', 'devnahian' ); ?></h5>
					<div class="bg-primary text-white p-3 rounded-4 mt-3 shadow-sm">
						<small class="d-block opacity-75"><?php esc_html_e( 'Merchant Number', 'devnahian' ); ?></small>
						<strong class="fs-4"><?php echo esc_html( $bkash_number ); ?></strong>
					</div>
					<img src="<?php echo esc_url( 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . rawurlencode( $bkash_number ) ); ?>" alt="<?php esc_attr_e( 'bKash Payment QR Code', 'devnahian' ); ?>" class="img-fluid mt-3 border p-2 bg-white rounded-3 shadow-sm" loading="lazy">
				</div>

				<form id="resourceOrderForm" class="row g-2">
					<div class="col-12">
						<input type="text" name="client_name" class="form-control shadow-none" placeholder="<?php esc_attr_e( 'Your Full Name', 'devnahian' ); ?>" required>
					</div>
					<div class="col-12">
						<input type="email" name="client_email" class="form-control shadow-none" placeholder="<?php esc_attr_e( 'Email Address', 'devnahian' ); ?>" required>
					</div>
					<div class="col-12">
						<input type="text" name="client_phone" class="form-control shadow-none" placeholder="<?php esc_attr_e( 'WhatsApp Number', 'devnahian' ); ?>" required>
					</div>
					<div class="col-6">
						<input type="text" name="bkash_number" class="form-control shadow-none" placeholder="<?php esc_attr_e( 'Sent From No.', 'devnahian' ); ?>" required>
					</div>
					<div class="col-6">
						<input type="text" name="trx_id" class="form-control shadow-none" placeholder="<?php esc_attr_e( 'Transaction ID', 'devnahian' ); ?>" required>
					</div>

					<?php wp_nonce_field( 'devnahian_resource_order', 'resource_order_nonce' ); ?>
					<input type="hidden" name="action" value="submit_resource_order">
					<input type="hidden" name="product_id" value="<?php echo absint( get_the_ID() ); ?>">

					<div class="col-12 mt-3">
						<button type="submit" id="submitBtn" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow">
							<?php esc_html_e( 'Submit Order', 'devnahian' ); ?>
						</button>
					</div>
				</form>
			</div>

			<div id="successSection" style="display:none;" class="text-center py-5">
				<div class="spinner-border text-warning mb-3" role="status" style="width: 3rem; height: 3rem;"></div>
				<h3 class="fw-bold"><?php esc_html_e( 'Verifying TrxID', 'devnahian' ); ?></h3>
				<p class="text-muted px-4"><?php esc_html_e( 'Thank you! We are manually verifying your payment. Your download link will be sent to WhatsApp within 1-6 hours.', 'devnahian' ); ?></p>
				<button type="button" class="btn btn-dark btn-sm px-4 rounded-pill" onclick="location.reload()">
					<?php esc_html_e( 'Done', 'devnahian' ); ?>
				</button>
			</div>
		</div>
	</div>

	<style>
	/* MODAL & UI STYLES */
	.dnr-modal-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:9999; display:flex; align-items:center; justify-content:center; backdrop-filter: blur(10px); }
	.dnr-modal-container { background:#fff; padding:40px; border-radius:30px; width:95%; max-width:460px; position:relative; animation: slideUp 0.3s ease-out; }
	@keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
	.close-modal { position:absolute; right:20px; top:15px; background:none; border:none; font-size:36px; color:#ddd; cursor:pointer; transition: 0.2s; }
	.close-modal:hover { color: #f00; }
	.form-control { border-radius:12px; padding: 12px; border: 1px solid #eee; background: #f9f9f9; }
	.form-control:focus { border-color: #0077b7; background: #fff; }

	/* CONTENT STYLES */
	.resource-entry-content { line-height: 1.8; color: #333; }
	.resource-entry-content h2, .resource-entry-content h3 { font-weight: 800; margin-top: 2rem; color: #000; }
	.gallery-card img { transition: 0.5s ease; cursor: zoom-in; }
	.gallery-card:hover img { transform: scale(1.03); }
	.dashicons { vertical-align: middle; }

	.btn.btn-outline-dark.py-2.rounded-3.fw-medium {
		display: block;
		background-color: #0077b7;
		color: #fff;
		border: 0;
		margin-top: 20px;
	}
	#buyNowBtn {
		width: 100%;
		background-color: #0077b7;
		padding: 5px 0 !important;
		font-size: 20px !important;
		display: flex;
		gap: 5px;
		justify-content: center;
		align-items: center;
	}
	.resource-features .dashicons.dashicons-yes {
		color: #0077b7 !important;
		margin-right: 10px;
	}
	.resource-features {
		margin-bottom: 2px;
	}
	</style>

	<script>
	jQuery(document).ready(function($) {
		$('#buyNowBtn').on('click', function() {
			$('#orderModal').fadeIn(200).css('display', 'flex');
		});
		$('.close-modal').on('click', function() {
			$('#orderModal').fadeOut(200);
		});

		$('#resourceOrderForm').on('submit', function(e) {
			e.preventDefault();
			const $btn = $('#submitBtn');
			$btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> <?php echo esc_js( __( 'Processing...', 'devnahian' ) ); ?>');

			$.ajax({
				url: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
				type: 'POST',
				data: $(this).serialize(),
				success: function(response) {
					if (response.success) {
						$('#formSection').fadeOut(300, function() {
							$('#successSection').fadeIn();
						});
					} else {
						alert('<?php echo esc_js( __( 'Submission failed: ', 'devnahian' ) ); ?>' + response.data);
						$btn.prop('disabled', false).text('<?php echo esc_js( __( 'Submit Order', 'devnahian' ) ); ?>');
					}
				},
				error: function() {
					alert('<?php echo esc_js( __( 'Connection error. Please try again.', 'devnahian' ) ); ?>');
					$btn.prop('disabled', false).text('<?php echo esc_js( __( 'Submit Order', 'devnahian' ) ); ?>');
				}
			});
		});
	});
	</script>

	<?php
endwhile;

get_footer();