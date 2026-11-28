<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

get_header();

$devnahian_blog_title = ( is_home() && ! is_front_page() ) ? single_post_title( '', false ) : __( 'Blogs', 'devnahian' );
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h4><?php echo esc_html( $devnahian_blog_title ); ?></h4>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'devnahian' ); ?></a></li>
						<li aria-hidden="true"> / </li>
						<li><?php echo esc_html( $devnahian_blog_title ); ?></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- blog-grid -->
	<section class="blog-grid">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-8 mt-30">
					<div class="row">
						<?php
						if ( have_posts() ) :

							/* Start the Loop */
							while ( have_posts() ) :
								the_post();
								$author_id = get_the_author_meta( 'ID' );
								?>
								<div class="col-lg-6 col-md-6">
									<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
										<?php if ( has_post_thumbnail() ) : ?>
											<div class="post-card-image">
												<a href="<?php the_permalink(); ?>">
													<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
												</a>
											</div>
										<?php endif; ?>

										<div class="post-card-content">
											<?php the_category( ', ' ); ?>
											<h5>
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h5>
											<?php the_excerpt(); ?>
											<div class="post-card-info">
												<ul class="list-inline">
													<li>
														<?php echo wp_kses_post( get_avatar( $author_id, 64 ) ); ?>
													</li>
													<li>
														<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
															<?php echo esc_html( get_the_author() ); ?>
														</a>
													</li>
													<li class="dot" aria-hidden="true"></li>
													<li><?php echo esc_html( get_the_date() ); ?></li>
												</ul>
											</div>
										</div>
									</article>
								</div>
								<?php
							endwhile;

						else :

							get_template_part( 'template-parts/content', 'none' );

						endif;
						?>

						<div class="col-12">
							<div class="pagination-main">
								<?php
								the_posts_pagination(
									array(
										'prev_text' => esc_html__( 'Previous', 'devnahian' ),
										'next_text' => esc_html__( 'Next', 'devnahian' ),
									)
								);
								?>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4">
					<?php get_sidebar(); ?>
				</div>
			</div>
		</div>
	</section><!--/-->

</main><!-- #main -->

<?php
get_footer();