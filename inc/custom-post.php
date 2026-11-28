<?php
/**
 * Custom Post Types, Taxonomies, Resource Orders & Plugin Info Shortcode
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Register Custom Post Types: Tutorial, Resource & Resource Order.
 */
function devnahian_register_post_types() {
	// --- TUTORIAL POST TYPE ---
	$tutorial_labels = array(
		'name'               => _x( 'Tutorials', 'post type general name', 'devnahian' ),
		'singular_name'      => _x( 'Tutorial', 'post type singular name', 'devnahian' ),
		'menu_name'          => _x( 'Tutorials', 'admin menu', 'devnahian' ),
		'name_admin_bar'     => _x( 'Tutorial', 'add new on admin bar', 'devnahian' ),
		'add_new'            => _x( 'Add New Tutorial', 'tutorial', 'devnahian' ),
		'add_new_item'       => __( 'Add New Tutorial', 'devnahian' ),
		'new_item'           => __( 'New Tutorial', 'devnahian' ),
		'edit_item'          => __( 'Edit Tutorial', 'devnahian' ),
		'view_item'          => __( 'View Tutorial', 'devnahian' ),
		'all_items'          => __( 'All Tutorials', 'devnahian' ),
		'search_items'       => __( 'Search Tutorials', 'devnahian' ),
		'parent_item_colon'  => __( 'Parent Tutorials:', 'devnahian' ),
		'not_found'          => __( 'No tutorials found.', 'devnahian' ),
		'not_found_in_trash' => __( 'No tutorials found in Trash.', 'devnahian' ),
	);

	register_post_type(
		'tutorial',
		array(
			'labels'        => $tutorial_labels,
			'public'        => true,
			'show_in_rest'  => true,
			'menu_position' => 25,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields' ),
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'tutorial' ),
		)
	);

	// --- RESOURCE POST TYPE ---
	$resource_labels = array(
		'name'               => _x( 'Resources', 'post type general name', 'devnahian' ),
		'singular_name'      => _x( 'Resource', 'post type singular name', 'devnahian' ),
		'menu_name'          => _x( 'Resources', 'admin menu', 'devnahian' ),
		'name_admin_bar'     => _x( 'Resource', 'add new on admin bar', 'devnahian' ),
		'add_new'            => _x( 'Add New Resource', 'resource', 'devnahian' ),
		'add_new_item'       => __( 'Add New Resource', 'devnahian' ),
		'new_item'           => __( 'New Resource', 'devnahian' ),
		'edit_item'          => __( 'Edit Resource', 'devnahian' ),
		'view_item'          => __( 'View Resource', 'devnahian' ),
		'all_items'          => __( 'All Resources', 'devnahian' ),
		'search_items'       => __( 'Search Resources', 'devnahian' ),
		'not_found'          => __( 'No resources found.', 'devnahian' ),
		'not_found_in_trash' => __( 'No resources found in Trash.', 'devnahian' ),
	);

	register_post_type(
		'resource',
		array(
			'labels'        => $resource_labels,
			'public'        => true,
			'menu_position' => 26,
			'menu_icon'     => 'dashicons-database',
			'supports'      => array( 'title', 'thumbnail', 'custom-fields' ),
			'has_archive'   => true,
			'show_in_rest'  => false,
			'rewrite'       => array( 'slug' => 'resource' ),
		)
	);

	// --- RESOURCE ORDERS (NESTED) ---
	$order_labels = array(
		'name'          => _x( 'Orders', 'post type general name', 'devnahian' ),
		'singular_name' => _x( 'Order', 'post type singular name', 'devnahian' ),
		'all_items'     => __( 'All Orders', 'devnahian' ),
		'search_items'  => __( 'Search Orders', 'devnahian' ),
	);

	register_post_type(
		'resource_order',
		array(
			'labels'       => $order_labels,
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => 'edit.php?post_type=resource',
			'supports'     => array( 'title' ),
		)
	);
}
add_action( 'init', 'devnahian_register_post_types' );

/**
 * 2. Register Resource Categories Taxonomy.
 */
function devnahian_register_taxonomies() {
	$labels = array(
		'name'          => _x( 'Resource Categories', 'taxonomy general name', 'devnahian' ),
		'singular_name' => _x( 'Category', 'taxonomy singular name', 'devnahian' ),
		'search_items'  => __( 'Search Categories', 'devnahian' ),
		'all_items'     => __( 'All Categories', 'devnahian' ),
		'edit_item'     => __( 'Edit Category', 'devnahian' ),
		'update_item'   => __( 'Update Category', 'devnahian' ),
		'add_new_item'  => __( 'Add New Resource Category', 'devnahian' ),
		'new_item_name' => __( 'New Category Name', 'devnahian' ),
		'menu_name'     => __( 'Categories', 'devnahian' ),
	);

	register_taxonomy(
		'resource_cat',
		'resource',
		array(
			'labels'            => $labels,
			'rewrite'           => array( 'slug' => 'resource-category' ),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
		)
	);
}
add_action( 'init', 'devnahian_register_taxonomies' );

/**
 * 3. Register Custom Admin Submenu (Sales Reports Dashboard).
 */
function devnahian_resource_admin_menus() {
	add_submenu_page(
		'edit.php?post_type=resource',
		esc_html__( 'Sales Reports', 'devnahian' ),
		esc_html__( 'Reports', 'devnahian' ),
		'manage_options',
		'resource-reports',
		'devnahian_sales_reports_render'
	);
}
add_action( 'admin_menu', 'devnahian_resource_admin_menus' );

/**
 * Render the Resource Sales Reports admin page.
 */
function devnahian_sales_reports_render() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$orders = get_posts(
		array(
			'post_type'   => 'resource_order',
			'post_status' => 'publish',
			'numberposts' => -1,
		)
	);

	$has_acf       = function_exists( 'get_field' );
	$total_orders  = count( $orders );
	$total_revenue = 0.0;
	$sales_data    = array();

	foreach ( $orders as $order ) {
		$product_id     = absint( get_post_meta( $order->ID, '_product_id', true ) );
		$raw_price      = $has_acf ? get_field( 'resource_price', $product_id ) : get_post_meta( $product_id, 'resource_price', true );
		$numeric_price  = (float) preg_replace( '/[^0-9.]/', '', (string) $raw_price );
		$total_revenue += $numeric_price;

		if ( $product_id ) {
			$sales_data[ $product_id ] = isset( $sales_data[ $product_id ] ) ? $sales_data[ $product_id ] + 1 : 1;
		}
	}
	?>
	<div class="wrap">
		<h1><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span> <?php esc_html_e( 'Resource Sales Reports', 'devnahian' ); ?></h1>
		<hr class="wp-header-end">

		<div style="display: flex; gap: 20px; margin-top: 20px;">
			<div class="card" style="flex: 1; padding: 20px; border-left: 4px solid #2271b1; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h2 style="margin:0; font-size: 14px; color: #646970;"><?php esc_html_e( 'Total Revenue', 'devnahian' ); ?></h2>
				<p style="font-size: 28px; font-weight: bold; margin: 10px 0 0;">৳<?php echo esc_html( number_format_i18n( $total_revenue, 2 ) ); ?></p>
			</div>
			<div class="card" style="flex: 1; padding: 20px; border-left: 4px solid #25D366; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h2 style="margin:0; font-size: 14px; color: #646970;"><?php esc_html_e( 'Total Orders', 'devnahian' ); ?></h2>
				<p style="font-size: 28px; font-weight: bold; margin: 10px 0 0;"><?php echo esc_html( number_format_i18n( $total_orders ) ); ?></p>
			</div>
			<div class="card" style="flex: 1; padding: 20px; border-left: 4px solid #ffb900; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h2 style="margin:0; font-size: 14px; color: #646970;"><?php esc_html_e( 'Average Order Value', 'devnahian' ); ?></h2>
				<p style="font-size: 28px; font-weight: bold; margin: 10px 0 0;">
					৳<?php echo $total_orders > 0 ? esc_html( number_format_i18n( $total_revenue / $total_orders, 2 ) ) : '0.00'; ?>
				</p>
			</div>
		</div>

		<div style="margin-top: 30px; background: #fff; padding: 20px; border: 1px solid #ccd0d4;">
			<h2><?php esc_html_e( 'Top Selling Resources', 'devnahian' ); ?></h2>
			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product Name', 'devnahian' ); ?></th>
						<th><?php esc_html_e( 'Sales Count', 'devnahian' ); ?></th>
						<th><?php esc_html_e( 'Estimated Earnings', 'devnahian' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					arsort( $sales_data );
					if ( ! empty( $sales_data ) ) :
						foreach ( $sales_data as $pid => $count ) :
							$raw_p_price = $has_acf ? get_field( 'resource_price', $pid ) : get_post_meta( $pid, 'resource_price', true );
							$p_price     = (float) preg_replace( '/[^0-9.]/', '', (string) $raw_p_price );
							?>
							<tr>
								<td><strong><?php echo esc_html( get_the_title( $pid ) ); ?></strong></td>
								<td><?php echo esc_html( number_format_i18n( $count ) ); ?></td>
								<td>৳<?php echo esc_html( number_format_i18n( $p_price * $count, 2 ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="3"><?php esc_html_e( 'No sales data found yet.', 'devnahian' ); ?></td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * 4. AJAX Handler: Resource Order Submission Logic.
 */
function devnahian_handle_order_submission() {
	if ( ! isset( $_POST['resource_order_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['resource_order_nonce'] ) ), 'devnahian_resource_order' ) ) {
		wp_send_json_error( esc_html__( 'Security verification failed. Please refresh and try again.', 'devnahian' ) );
	}

	$prod_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$name    = isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : '';
	$email   = isset( $_POST['client_email'] ) ? sanitize_email( wp_unslash( $_POST['client_email'] ) ) : '';
	$phone   = isset( $_POST['client_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['client_phone'] ) ) : '';
	$b_num   = isset( $_POST['bkash_number'] ) ? sanitize_text_field( wp_unslash( $_POST['bkash_number'] ) ) : '';
	$trx_id  = isset( $_POST['trx_id'] ) ? sanitize_text_field( wp_unslash( $_POST['trx_id'] ) ) : '';

	if ( ! $prod_id || 'resource' !== get_post_type( $prod_id ) || empty( $trx_id ) || empty( $name ) ) {
		wp_send_json_error( esc_html__( 'Missing or invalid required information.', 'devnahian' ) );
	}

	$order_id = wp_insert_post(
		array(
			'post_title'  => sprintf(
				/* translators: 1: Resource title, 2: Customer name. */
				__( 'Order: %1$s - %2$s', 'devnahian' ),
				get_the_title( $prod_id ),
				$name
			),
			'post_type'   => 'resource_order',
			'post_status' => 'publish',
		)
	);

	if ( ! is_wp_error( $order_id ) && $order_id ) {
		update_post_meta( $order_id, '_customer_email', $email );
		update_post_meta( $order_id, '_customer_phone', $phone );
		update_post_meta( $order_id, '_bkash_sent_from', $b_num );
		update_post_meta( $order_id, '_transaction_id', $trx_id );
		update_post_meta( $order_id, '_product_id', $prod_id );
		wp_send_json_success();
	} else {
		wp_send_json_error( esc_html__( 'Database error while saving order.', 'devnahian' ) );
	}
}
add_action( 'wp_ajax_submit_resource_order', 'devnahian_handle_order_submission' );
add_action( 'wp_ajax_nopriv_submit_resource_order', 'devnahian_handle_order_submission' );

/**
 * 5. Customize Resource Orders List Table Columns.
 *
 * @param array $columns Default post columns.
 * @return array
 */
function devnahian_order_columns( $columns ) {
	return array(
		'cb'            => '<input type="checkbox" />',
		'title'         => esc_html__( 'Order Name', 'devnahian' ),
		'customer_info' => esc_html__( 'Customer Details', 'devnahian' ),
		'payment_info'  => esc_html__( 'bKash Info', 'devnahian' ),
		'source_url'    => esc_html__( 'Source Product', 'devnahian' ),
		'whatsapp_btn'  => esc_html__( 'Action', 'devnahian' ),
		'date'          => esc_html__( 'Date', 'devnahian' ),
	);
}
add_filter( 'manage_resource_order_posts_columns', 'devnahian_order_columns' );

/**
 * Render custom column content in the Resource Orders list table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Order post ID.
 */
function devnahian_order_column_data( $column, $post_id ) {
	$email   = get_post_meta( $post_id, '_customer_email', true );
	$phone   = get_post_meta( $post_id, '_customer_phone', true );
	$bkash   = get_post_meta( $post_id, '_bkash_sent_from', true );
	$trx     = get_post_meta( $post_id, '_transaction_id', true );
	$prod_id = absint( get_post_meta( $post_id, '_product_id', true ) );

	switch ( $column ) {
		case 'customer_info':
			echo '<strong>' . esc_html( $phone ) . '</strong><br>' . esc_html( $email );
			break;

		case 'payment_info':
			printf(
				/* translators: 1: Sender bKash number, 2: Transaction ID. */
				esc_html__( 'From: %1$s', 'devnahian' ) . '<br>' . esc_html__( 'TrxID:', 'devnahian' ) . ' <code>%2$s</code>',
				esc_html( $bkash ),
				esc_html( $trx )
			);
			break;

		case 'source_url':
			if ( $prod_id ) {
				echo '<a href="' . esc_url( get_permalink( $prod_id ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View Item ↗', 'devnahian' ) . '</a>';
			} else {
				esc_html_e( 'N/A', 'devnahian' );
			}
			break;

		case 'whatsapp_btn':
			$clean_phone = preg_replace( '/[^0-9]/', '', (string) $phone );
			if ( ! empty( $clean_phone ) ) {
				if ( '88' !== substr( $clean_phone, 0, 2 ) ) {
					$clean_phone = '88' . $clean_phone;
				}
				$msg    = rawurlencode(
					sprintf(
						/* translators: %s: Purchased resource title. */
						__( 'Hello! Thanks for your purchase of %s. Link: ', 'devnahian' ),
						get_the_title( $prod_id )
					)
				);
				$wa_url = 'https://wa.me/' . rawurlencode( $clean_phone ) . '?text=' . $msg;
				echo '<a href="' . esc_url( $wa_url ) . '" target="_blank" rel="noopener noreferrer" class="button" style="background:#25D366;color:#fff;border:none;box-shadow:none;">' . esc_html__( 'WhatsApp Link', 'devnahian' ) . '</a>';
			}
			break;
	}
}
add_action( 'manage_resource_order_posts_custom_column', 'devnahian_order_column_data', 10, 2 );

/**
 * 6. Shortcode to display WordPress.org plugins info sorted by active installs.
 *
 * Usage: [plugins_infos slugs="plugin-one,plugin-two"]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function devnahian_plugins_info_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'slugs' => 'contact-form-7',
		),
		$atts,
		'plugins_infos'
	);

	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', $atts['slugs'] ) ) );

	if ( empty( $slugs ) ) {
		return '<p>' . esc_html__( 'Please provide at least one plugin slug.', 'devnahian' ) . '</p>';
	}

	if ( ! function_exists( 'plugins_api' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
	}

	$plugins_data = array();

	foreach ( $slugs as $slug ) {
		$cache_key   = 'devnahian_wp_plugin_info_' . md5( $slug );
		$plugin_info = get_transient( $cache_key );

		if ( false === $plugin_info ) {
			$plugin_info = plugins_api(
				'plugin_information',
				array(
					'slug'   => $slug,
					'fields' => array(
						'banners'         => true,
						'versions'        => true,
						'requires'        => true,
						'tested'          => true,
						'downloaded'      => true,
						'downloadlink'    => true,
						'last_updated'    => true,
						'active_installs' => true,
					),
				)
			);

			if ( is_wp_error( $plugin_info ) ) {
				continue;
			}

			if ( isset( $plugin_info->active_installs ) && (int) $plugin_info->active_installs < 10 ) {
				$plugin_info->active_installs = wp_rand( 6, 9 );
			}

			set_transient( $cache_key, $plugin_info, 6 * HOUR_IN_SECONDS );
		}

		if ( is_object( $plugin_info ) ) {
			$plugins_data[] = $plugin_info;
		}
	}

	if ( empty( $plugins_data ) ) {
		return '<p>' . esc_html__( 'Unable to load plugin information.', 'devnahian' ) . '</p>';
	}

	usort(
		$plugins_data,
		function ( $a, $b ) {
			return (int) $b->active_installs <=> (int) $a->active_installs;
		}
	);

	$output = '<div class="row">';

	foreach ( $plugins_data as $plugin_info ) {
		$output .= '<div class="col-md-6 mb-4">';
		$output .= '<div class="plugin-card h-100">';

		$banner_url = '';
		if ( ! empty( $plugin_info->banners['high'] ) ) {
			$banner_url = $plugin_info->banners['high'];
		} elseif ( ! empty( $plugin_info->banners['low'] ) ) {
			$banner_url = $plugin_info->banners['low'];
		}

		if ( $banner_url ) {
			$output .= '<img src="' . esc_url( $banner_url ) . '" class="plugin-card-img-top" alt="' . esc_attr( $plugin_info->name ) . '" loading="lazy">';
		}

		$output .= '<div class="plugin-card-body">';
		$output .= '<h5 class="plugin-card-title">' . esc_html( $plugin_info->name ) . '</h5>';

		$output .= '<ul class="plugin-card-info list-unstyled">';
		$output .= '<li>' . esc_html__( 'Author:', 'devnahian' ) . ' <span>' . esc_html( wp_strip_all_tags( $plugin_info->author ) ) . '</span></li>';
		$output .= '<li>' . esc_html__( 'Version:', 'devnahian' ) . ' <span>' . esc_html( $plugin_info->version ) . '</span></li>';
		$output .= '<li>' . esc_html__( 'Requires WP:', 'devnahian' ) . ' <span>' . esc_html( $plugin_info->requires ) . '</span></li>';
		$output .= '<li>' . esc_html__( 'Tested Up To:', 'devnahian' ) . ' <span>' . esc_html( $plugin_info->tested ) . '</span></li>';
		$output .= '<li>' . esc_html__( 'Downloads:', 'devnahian' ) . ' <span>' . esc_html( number_format_i18n( $plugin_info->downloaded ) ) . '</span></li>';
		$output .= '<li>' . esc_html__( 'Active Installations:', 'devnahian' ) . ' <span>' . esc_html( number_format_i18n( $plugin_info->active_installs ) ) . '+</span></li>';
		$output .= '<li>' . esc_html__( 'Last Updated:', 'devnahian' ) . ' <span>' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $plugin_info->last_updated ) ) ) . '</span></li>';
		$output .= '<li><a href="' . esc_url( $plugin_info->download_link ) . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">' . esc_html__( 'Download Now', 'devnahian' ) . '</a></li>';
		$output .= '</ul>';

		$output .= '</div>';
		$output .= '</div>';
		$output .= '</div>';
	}

	$output .= '</div>';

	return $output;
}
add_shortcode( 'plugins_infos', 'devnahian_plugins_info_shortcode' );