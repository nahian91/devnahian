<?php
/**
 * Template for displaying courses
 *
 * @package Tutor\Templates
 * @subpackage CourseArchive
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.5.8
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TUTOR\Input;

if ( ! function_exists( 'tutor_utils' ) || ! function_exists( 'tutor_load_template' ) ) {
	get_header();
	get_footer();
	return;
}

tutor_utils()->tutor_custom_header();
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="post-single-content">
						<h4><?php esc_html_e( 'Courses', 'devnahian' ); ?></h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$get = ( isset( $_GET['course_filter'] ) && class_exists( '\TUTOR\Input' ) )
		? Input::sanitize_array( wp_unslash( $_GET ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		: array();

	$has_custom_filter = false;
	if ( isset( $get['course_filter'] ) && class_exists( '\Tutor\Course_Filter' ) ) {
		$filter = ( new \Tutor\Course_Filter( false ) )->load_listing( $get, true );
		query_posts( $filter ); // phpcs:ignore WordPress.WP.DiscouragedFunctions.query_posts_query_posts
		$has_custom_filter = true;
	}

	// Load the template.
	tutor_load_template(
		'archive-course-init',
		array_merge(
			$get,
			array(
				'course_filter'     => (bool) tutor_utils()->get_option( 'course_archive_filter', false ),
				'supported_filters' => tutor_utils()->get_option( 'supported_course_filters', array() ),
				'loop_content_only' => false,
			)
		)
	);

	if ( $has_custom_filter ) {
		wp_reset_query(); // phpcs:ignore WordPress.WP.DiscouragedFunctions.wp_reset_query_wp_reset_query
	}
	?>

</main><!-- #main -->

<?php
tutor_utils()->tutor_custom_footer();