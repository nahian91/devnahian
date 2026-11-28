<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			$devnahian_comment_count = (int) get_comments_number();
			if ( 1 === $devnahian_comment_count ) {
				esc_html_e( '1 Comment', 'devnahian' );
			} else {
				printf(
					/* translators: %1$s: Comment count number. */
					esc_html( _nx( '%1$s Comment', '%1$s Comments', $devnahian_comment_count, 'comments title', 'devnahian' ) ),
					esc_html( number_format_i18n( $devnahian_comment_count ) )
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ul class="widget-comments">
			<?php
			$comment_callback = null;
			if ( function_exists( 'devnahian_comment' ) ) {
				$comment_callback = 'devnahian_comment';
			} elseif ( function_exists( 'mytheme_comment' ) ) {
				$comment_callback = 'mytheme_comment';
			}

			wp_list_comments(
				array(
					'style'      => 'ul',
					'short_ping' => true,
					'callback'   => $comment_callback,
				)
			);
			?>
		</ul><!-- .widget-comments -->

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'devnahian' ); ?></p>
			<?php
		endif;

	endif; // Check for have_comments().

	comment_form();
	?>

</div><!-- #comments -->