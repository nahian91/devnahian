<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

?>

	<!-- Footer -->
	<footer class="footer" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-3">
					<div class="single-footer">
						<h4><?php esc_html_e( 'About Me', 'devnahian' ); ?></h4>
						<p><?php esc_html_e( 'I am a web developer and freelancer with a passion for teaching, creating video tutorials, and blogging about web development to help others learn and understand the subject more effectively.', 'devnahian' ); ?></p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="single-footer">
						<h4><?php esc_html_e( 'Popular Courses', 'devnahian' ); ?></h4>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer-1',
								'fallback_cb'    => false,
							)
						);
						?>
					</div>
				</div>
				<div class="col-md-2">
					<div class="single-footer">
						<h4><?php esc_html_e( 'Quick Links', 'devnahian' ); ?></h4>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer-2',
								'fallback_cb'    => false,
							)
						);
						?>
					</div>
				</div>
				<div class="col-md-3">
					<div class="single-footer">
						<h4><?php esc_html_e( 'Contact Me', 'devnahian' ); ?></h4>
						<ul>
							<li>
								<a href="mailto:nahiansylhet@gmail.com">
									<i class="fa fa-envelope" aria-hidden="true"></i>
									<?php echo esc_html( 'nahiansylhet@gmail.com' ); ?>
								</a>
							</li>
							<li>
								<a href="tel:+8801686195607">
									<i class="fa fa-whatsapp" aria-hidden="true"></i>
									<?php echo esc_html( '01686195607' ); ?>
								</a>
							</li>
							<li>
								<a href="https://www.facebook.com/nahian01" target="_blank" rel="noopener noreferrer">
									<i class="fa fa-facebook" aria-hidden="true"></i>
									<?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<div class="footer-bottom">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="copyright">
						<p>
							<?php
							printf(
								/* translators: %s: Current year. */
								esc_html__( '© %s Abdullah Nahian. All Rights Reserved.', 'devnahian' ),
								esc_html( gmdate( 'Y' ) )
							);
							?>
						</p>
					</div>
					<div class="back">
						<a href="#page" class="back-top" aria-label="<?php esc_attr_e( 'Back to top', 'devnahian' ); ?>">
							<i class="arrow_up" aria-hidden="true"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--/-->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>