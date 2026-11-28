<?php
/**
 * Collection Block Template
 *
 * @param array $block The block settings and attributes.
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Create id attribute allowing for custom "anchor" value.
$block_id = isset( $block['id'] ) ? 'collection-' . $block['id'] : 'collection-' . wp_unique_id();
if ( ! empty( $block['anchor'] ) ) {
	$block_id = sanitize_title( $block['anchor'] );
}

// Create class attribute allowing for custom "className" and "align" values.
$class_names = array( 'collection' );
if ( ! empty( $block['className'] ) ) {
	$custom_classes = preg_split( '/\s+/', trim( $block['className'] ) );
	foreach ( $custom_classes as $custom_class ) {
		$class_names[] = sanitize_html_class( $custom_class );
	}
}
if ( ! empty( $block['align'] ) ) {
	$class_names[] = 'align' . sanitize_html_class( $block['align'] );
}

// Load ACF fields safely.
$has_acf     = function_exists( 'get_field' );
$thumb       = $has_acf ? get_field( 'code_thumb' ) : '';
$title       = $has_acf ? get_field( 'code_title' ) : '';
$author      = $has_acf ? get_field( 'code_author' ) : '';
$tech_used   = $has_acf ? get_field( 'code_tech_used' ) : '';
$description = $has_acf ? get_field( 'code_description' ) : '';
$demo_link   = $has_acf ? get_field( 'code_link' ) : '';
?>

<div id="<?php echo esc_attr( $block_id ); ?>" class="<?php echo esc_attr( implode( ' ', array_filter( $class_names ) ) ); ?>">

	<?php
	if ( ! empty( $thumb ) ) :
		if ( is_array( $thumb ) && ! empty( $thumb['ID'] ) ) {
			echo wp_get_attachment_image(
				$thumb['ID'],
				'medium_large',
				false,
				array( 'loading' => 'lazy' )
			);
		} elseif ( is_array( $thumb ) && ! empty( $thumb['url'] ) ) {
			$thumb_alt = ! empty( $thumb['alt'] ) ? $thumb['alt'] : $title;
			echo '<img src="' . esc_url( $thumb['url'] ) . '" alt="' . esc_attr( $thumb_alt ) . '" loading="lazy">';
		} elseif ( is_numeric( $thumb ) ) {
			echo wp_get_attachment_image(
				(int) $thumb,
				'medium_large',
				false,
				array( 'loading' => 'lazy' )
			);
		} elseif ( is_string( $thumb ) ) {
			echo '<img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( $title ) . '" loading="lazy">';
		}
	endif;
	?>

	<?php if ( ! empty( $title ) ) : ?>
		<h4><?php echo esc_html( $title ); ?></h4>
	<?php endif; ?>

	<table>
		<?php if ( ! empty( $author ) ) : ?>
			<tr>
				<th><?php esc_html_e( 'Author', 'devnahian' ); ?></th>
				<td itemprop="author"><?php echo esc_html( $author ); ?></td>
			</tr>
		<?php endif; ?>

		<?php if ( ! empty( $tech_used ) ) : ?>
			<tr>
				<th><?php esc_html_e( 'Tech used', 'devnahian' ); ?></th>
				<td itemprop="programmingLanguage"><?php echo esc_html( $tech_used ); ?></td>
			</tr>
		<?php endif; ?>

		<?php if ( ! empty( $description ) ) : ?>
			<tr>
				<th><?php esc_html_e( 'Description', 'devnahian' ); ?></th>
				<td itemprop="description"><?php echo esc_html( $description ); ?></td>
			</tr>
		<?php endif; ?>

		<?php if ( ! empty( $demo_link ) ) : ?>
			<tr>
				<th><?php esc_html_e( 'Live Preview', 'devnahian' ); ?></th>
				<td>
					<a href="<?php echo esc_url( $demo_link ); ?>" target="_blank" rel="noopener noreferrer" itemprop="codeRepository">
						<?php esc_html_e( 'Demo & Code', 'devnahian' ); ?>
					</a>
				</td>
			</tr>
		<?php endif; ?>
	</table>
</div>