<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="google-adsense-account" content="ca-pub-5810116187271532">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-F2ER1G9M45"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-F2ER1G9M45');
	</script>

	<?php if ( is_single() || is_home() || is_category() || is_tag() ) : ?>
		<!-- Google AdSense Code -->
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5810116187271532" crossorigin="anonymous"></script>
	<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'devnahian' ); ?></a>

	<!-- Loading -->
	<div class="loading">
		<div class="circle"></div>
	</div>
	<!-- Loading -->

	<section class="header-top-area">
		<div class="container-fluid">
			<div class="row align-items-center">
				<div class="col-md-6">
					<ul class="header-info d-flex">
						<li class="d-flex align-items-center">
							<a href="mailto:nahiansylhet@gmail.com">
								<i class="fa fa-envelope" aria-hidden="true"></i> <?php echo esc_html( 'nahiansylhet@gmail.com' ); ?>
							</a>
						</li>
						<li class="d-flex align-items-center">
							<a href="tel:+8801686195607">
								<i class="fa fa-whatsapp" aria-hidden="true"></i> <?php echo esc_html( '01686195607' ); ?>
							</a>
						</li>
					</ul>
				</div>
				<div class="col-md-6">
					<ul class="header-social d-flex justify-content-end">
						<li>
							<a href="https://www.facebook.com/nahian01/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Facebook', 'devnahian' ); ?>">
								<i class="fa fa-facebook" aria-hidden="true"></i>
							</a>
						</li>
						<li>
							<a href="https://www.linkedin.com/in/nahian91/" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'devnahian' ); ?>">
								<i class="fa fa-linkedin" aria-hidden="true"></i>
							</a>
						</li>
						<li>
							<a href="https://www.youtube.com/@CodewithAbdullahNahian" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'YouTube', 'devnahian' ); ?>">
								<i class="fa fa-youtube" aria-hidden="true"></i>
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Navigation -->
	<nav class="header-area" aria-label="<?php esc_attr_e( 'Primary Navigation', 'devnahian' ); ?>">
		<div class="container-fluid">
			<div class="row align-items-center">
				<div class="col-md-2">
					<!-- Logo -->
					<div class="logo">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?>
						</a>
					</div>
					<!-- Logo -->
				</div>

				<div class="col-md-6 text-center">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'mainmenu',
							'fallback_cb'    => false,
						)
					);
					?>
				</div>

				<div class="col-md-4">
					<div class="header-profile">
						<?php
						if ( is_user_logged_in() ) :
							$current_user  = wp_get_current_user();
							$user_name     = $current_user->display_name;
							$avatar        = get_avatar( $current_user->ID, 64 );
							$dashboard_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' );
							?>
							<p>
								<a href="<?php echo esc_url( $dashboard_url ); ?>">
									<?php echo wp_kses_post( $avatar ); ?>
									<?php
									printf(
										/* translators: %s: Current user's display name. */
										esc_html__( 'Hi, %s', 'devnahian' ),
										esc_html( $user_name )
									);
									?>
								</a>
							</p>
						<?php else : ?>
							<?php
							$login_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' );
							?>
							<p>
								<a class="btn-custom" href="<?php echo esc_url( $login_url ); ?>">
									<?php esc_html_e( 'Dashboard', 'devnahian' ); ?>
								</a>
							</p>
						<?php endif; ?>

						<?php if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
							<div class="mini-cart">
								<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-icon" aria-label="<?php esc_attr_e( 'View shopping cart', 'devnahian' ); ?>">
									<i class="fa fa-shopping-cart" aria-hidden="true"></i>
									<span class="cart-count">
										<?php echo absint( WC()->cart->get_cart_contents_count() ); ?>
									</span>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</nav>
	<!-- Navigation -->