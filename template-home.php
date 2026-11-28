<?php
/**
 * Template Name: Home
 *
 * @package devnahian
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="courses-area">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<span><?php esc_html_e( 'Featured Courses', 'devnahian' ); ?></span>
						<h4><?php esc_html_e( 'Gain Knowledge That Matters', 'devnahian' ); ?></h4>
						<p><?php esc_html_e( 'Our courses combine practical learning with hands-on experience. Whether you are starting out or advancing your career, our programs provide the knowledge and tools needed to achieve measurable results.', 'devnahian' ); ?></p>
					</div>
				</div>
			</div>
			<div class="row">

			</div>
		</div>
	</section>

	<!-- blog-grid -->
	<section class="blog-grid">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<span><?php esc_html_e( 'Latest Insights', 'devnahian' ); ?></span>
						<h4><?php esc_html_e( 'Explore Our Recent Blog Posts', 'devnahian' ); ?></h4>
						<p><?php esc_html_e( 'Stay updated with fresh insights, practical tips, and in-depth guides crafted to help you grow your skills and stay ahead in the digital world. Our latest articles cover trends, tutorials, and strategies you can apply right away.', 'devnahian' ); ?></p>
					</div>
				</div>
			</div>
			<div class="row mt-5">
				<?php
				$args = array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				);

				$latest_posts_query = new WP_Query( $args );

				if ( $latest_posts_query->have_posts() ) :

					/* Start the Loop */
					while ( $latest_posts_query->have_posts() ) :
						$latest_posts_query->the_post();
						$author_id = get_the_author_meta( 'ID' );
						?>
						<div class="col-lg-4 col-md-4">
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

				wp_reset_postdata();
				?>
			</div>
		</div>
	</section><!--/-->

</main><!-- #main -->

<?php
get_footer();