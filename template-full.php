<?php
/**
 * Template Name: Template Full Width
 *
 * @package devnahian
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'devnahian' ),
					'after'  => '</div>',
				)
			);
			?>
		</article><!-- #post-<?php the_ID(); ?> -->
		<?php
	endwhile; // End of the loop.
	?>

</main><!-- #main -->

<?php
get_footer();