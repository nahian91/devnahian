<?php
/**
 * Display single login
 *
 * @package Tutor\Templates
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tutor_utils' ) || ! function_exists( 'tutor' ) ) {
	return;
}

if ( ! tutor_utils()->get_option( 'enable_tutor_native_login', null, true, true ) ) {
	// Redirect to wp native login page.
	$redirect_url = wp_login_url( tutor_utils()->get_current_url() );
	if ( ! headers_sent() ) {
		wp_safe_redirect( $redirect_url );
		exit;
	}
}

tutor_utils()->tutor_custom_header();

// phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores
do_action( 'tutor/template/login/before/wrap' );
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcumb.jpg' ); ?>');">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="post-single-content">
						<h4><?php esc_html_e( 'Login', 'devnahian' ); ?></h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<div <?php tutor_post_class( 'tutor-page-wrap' ); ?>>
		<div class="tutor-template-segment tutor-login-wrap">

			<div class="tutor-login-form-wrapper">
				<div class="tutor-fs-5 tutor-color-black tutor-mb-32">
					<?php esc_html_e( 'Hi, Welcome back!', 'tutor' ); ?>
				</div>
				<?php
				// Load form template.
				$login_form = trailingslashit( tutor()->path ) . 'templates/login-form.php';
				if ( function_exists( 'tutor_load_template_from_custom_path' ) ) {
					tutor_load_template_from_custom_path( $login_form, false );
				}
				?>
			</div>
			<?php do_action( 'tutor_after_login_form_wrapper' ); ?>
		</div>
	</div>

</main><!-- #main -->

<?php
// phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores
do_action( 'tutor/template/login/after/wrap' );
tutor_utils()->tutor_custom_footer();