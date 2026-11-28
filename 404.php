<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package devnahian
 */

get_header();
?>

	<main id="primary" class="site-main">
		<section class="error-404 not-found">
			<div class="container">
				<div class="row">
					<div class="col-md-12 text-center">
						<header class="page-header">
							<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'devnahian' ); ?></h1>
						</header><!-- .page-header -->

						<div class="page-content">
							<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search or return to the homepage?', 'devnahian' ); ?></p>

							<?php get_search_form(); ?>

							<p class="mt-4">
								<a class="btn-custom" href="<?php echo esc_url( home_url( '/' ) ); ?>">
									<?php esc_html_e( 'Back to Home', 'devnahian' ); ?>
								</a>
							</p>
						</div><!-- .page-content -->
					</div>
				</div>
			</div>
		</section><!-- .error-404 -->
	</main><!-- #main -->

<?php
get_footer();