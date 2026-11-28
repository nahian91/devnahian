<?php
/**
 * Internal Collection Block Template (SEO Optimized, No Inline CSS)
 *
 * @param array $block The block settings and attributes.
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Create id attribute allowing for custom "anchor" value.
$block_id = isset( $block['id'] ) ? 'internal-collection-' . $block['id'] : 'internal-collection-' . wp_unique_id();
if ( ! empty( $block['anchor'] ) ) {
	$block_id = sanitize_title( $block['anchor'] );
}

// Create class attribute allowing for custom "className" and "align" values.
$class_names = array( 'internal-collection' );
if ( ! empty( $block['className'] ) ) {
	$custom_classes = preg_split( '/\s+/', trim( $block['className'] ) );
	foreach ( $custom_classes as $custom_class ) {
		$class_names[] = sanitize_html_class( $custom_class );
	}
}
if ( ! empty( $block['align'] ) ) {
	$class_names[] = 'align' . sanitize_html_class( $block['align'] );
}

// Load ACF relationship / post object field safely.
$internal_collections = function_exists( 'get_field' ) ? get_field( 'internal_collections' ) : array();

if ( empty( $internal_collections ) || ! is_array( $internal_collections ) ) {
	return;
}
?>

<div id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( implode( ' ', array_filter( $class_names ) ) ); ?>">
	<div class="internal-collection-link">
		<h5><?php esc_html_e( 'Handpicked Posts You Can’t Miss', 'devnahian' ); ?></h5>
		<div class="row">
			<?php
			foreach ( $internal_collections as $collection ) :
				$post_id = is_object( $collection ) ? $collection->ID : absint( $collection );
				if ( ! $post_id ) {
					continue;
				}
				?>
				<div class="col-md-6">
					<span>
						<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
							<?php echo esc_html( get_the_title( $post_id ) ); ?>
						</a>
					</span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<!-- Internal Collection Section End -->