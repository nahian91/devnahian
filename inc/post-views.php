<?php
/**
 * Post Views & Analytics Tracking
 *
 * Tracks unique daily views, total views, and average watch time,
 * and renders an admin analytics dashboard under Posts -> Analytics.
 *
 * @package devnahian
 */

/* ==========================================================================
   1. CORE HELPER FUNCTIONS
   ========================================================================== */

if ( ! function_exists( 'infinity_get_user_ip' ) ) {
	/**
	 * Retrieve and validate the current visitor's IP address.
	 *
	 * @return string
	 */
	function infinity_get_user_ip() {
		$ip = '';

		if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$forwarded = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
			$parts     = explode( ',', $forwarded );
			$ip        = trim( $parts[0] );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$validated_ip = filter_var( $ip, FILTER_VALIDATE_IP );

		return $validated_ip ? $validated_ip : '0.0.0.0';
	}
}

if ( ! function_exists( 'infinity_is_bot' ) ) {
	/**
	 * Detect common search engine and crawler bots via User-Agent.
	 *
	 * @return bool
	 */
	function infinity_is_bot() {
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] )
			? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) )
			: '';

		if ( empty( $user_agent ) ) {
			return false;
		}

		$bots = array( 'bot', 'crawl', 'slurp', 'spider', 'mediapartners', 'lighthouse' );
		foreach ( $bots as $bot ) {
			if ( false !== strpos( $user_agent, $bot ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'devnahian_format_watch_time' ) ) {
	/**
	 * Format seconds into HH:MM:SS or MM:SS.
	 *
	 * @param int|float $seconds Duration in seconds.
	 * @return string
	 */
	function devnahian_format_watch_time( $seconds ) {
		$seconds = (int) round( $seconds );
		$hours   = (int) floor( $seconds / 3600 );
		$minutes = (int) floor( ( $seconds % 3600 ) / 60 );
		$secs    = $seconds % 60;

		return $hours > 0
			? sprintf( '%02d:%02d:%02d', $hours, $minutes, $secs )
			: sprintf( '%02d:%02d', $minutes, $secs );
	}
}

if ( ! function_exists( 'devnahian_get_post_views' ) ) {
	/**
	 * Get total post views count.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_post_views( $post_id ) {
		$count = (int) get_post_meta( $post_id, 'post_views_count', true );
		return $count ? $count : 0;
	}
}

if ( ! function_exists( 'devnahian_get_total_views_by_meta' ) ) {
	/**
	 * Sum all daily unique views stored in post meta.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_total_views_by_meta( $post_id ) {
		$keys = get_post_custom_keys( $post_id );
		if ( ! $keys ) {
			return 0;
		}

		$total = 0;
		foreach ( $keys as $key ) {
			if ( 0 === strpos( $key, '_infinity_unique_views_' ) ) {
				$views = get_post_meta( $post_id, $key, true );
				if ( is_array( $views ) ) {
					$total += count( $views );
				}
			}
		}

		return $total;
	}
}

if ( ! function_exists( 'devnahian_get_total_views_by_date' ) ) {
	/**
	 * Sum cumulative unique views up to a given Y-m-d date.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $date    Date string (Y-m-d).
	 * @return int
	 */
	function devnahian_get_total_views_by_date( $post_id, $date ) {
		$keys = get_post_custom_keys( $post_id );
		if ( ! $keys ) {
			return 0;
		}

		$total = 0;
		foreach ( $keys as $key ) {
			if ( 0 === strpos( $key, '_infinity_unique_views_' ) ) {
				$key_date = str_replace( '_infinity_unique_views_', '', $key );
				if ( $key_date <= $date ) {
					$views = get_post_meta( $post_id, $key, true );
					if ( is_array( $views ) ) {
						$total += count( $views );
					}
				}
			}
		}

		return $total;
	}
}

if ( ! function_exists( 'devnahian_get_todays_views' ) ) {
	/**
	 * Get unique views count for today.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_todays_views( $post_id ) {
		$today = wp_date( 'Y-m-d' );
		$views = get_post_meta( $post_id, '_infinity_unique_views_' . $today, true );

		return is_array( $views ) ? count( $views ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_yesterdays_views' ) ) {
	/**
	 * Get unique views count for yesterday.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_yesterdays_views( $post_id ) {
		$yesterday = wp_date( 'Y-m-d', strtotime( '-1 day' ) );
		$views     = get_post_meta( $post_id, '_infinity_unique_views_' . $yesterday, true );

		return is_array( $views ) ? count( $views ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_post_avg_watch_time' ) ) {
	/**
	 * Calculate average watch time in seconds for a post on a given date.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $date    Optional. Date string (Y-m-d). Defaults to today.
	 * @return int
	 */
	function devnahian_get_post_avg_watch_time( $post_id, $date = '' ) {
		$date     = $date ? $date : wp_date( 'Y-m-d' );
		$watchers = get_post_meta( $post_id, '_infinity_watch_time_' . $date, true );

		if ( ! is_array( $watchers ) || empty( $watchers ) ) {
			return 0;
		}

		$total  = array_sum( $watchers );
		$unique = count( $watchers );

		return $unique ? (int) round( $total / $unique ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_theme_collection_block_count' ) ) {
	/**
	 * Count occurrences of the acf/theme-collections block in a post.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_theme_collection_block_count( $post_id ) {
		$post = get_post( $post_id );
		if ( empty( $post->post_content ) ) {
			return 0;
		}

		$blocks = parse_blocks( $post->post_content );
		$target = 'acf/theme-collections';
		$count  = 0;

		$walker = function ( $blocks ) use ( &$count, $target, &$walker ) {
			foreach ( $blocks as $block ) {
				if ( ! empty( $block['blockName'] ) && $block['blockName'] === $target ) {
					$count++;
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$walker( $block['innerBlocks'] );
				}
			}
		};

		$walker( $blocks );

		return $count;
	}
}

/* ==========================================================================
   2. TRACKING & DATA COLLECTION
   ========================================================================== */

if ( ! function_exists( 'infinity_track_unique_post_views' ) ) {
	/**
	 * Track unique daily post views using IP and cookie deduplication.
	 */
	function infinity_track_unique_post_views() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$today       = wp_date( 'Y-m-d' );
		$meta_key    = '_infinity_unique_views_' . $today;
		$user_ip     = infinity_get_user_ip();
		$cookie_name = 'infinity_post_' . $post_id;

		$viewers = get_post_meta( $post_id, $meta_key, true );
		if ( ! is_array( $viewers ) ) {
			$viewers = array();
		}

		$ips = array_column( $viewers, 'ip' );
		if ( ! in_array( $user_ip, $ips, true ) && ! isset( $_COOKIE[ $cookie_name ] ) ) {
			$viewers[] = array(
				'ip'   => $user_ip,
				'time' => wp_date( 'Y-m-d H:i:s' ),
			);
			update_post_meta( $post_id, $meta_key, $viewers );

			$end_of_day = strtotime( 'tomorrow' ) - 1;
			setcookie( $cookie_name, 'true', $end_of_day, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$_COOKIE[ $cookie_name ] = 'true';
		}
	}
}
add_action( 'template_redirect', 'infinity_track_unique_post_views', 20 );

if ( ! function_exists( 'infinity_track_total_post_views' ) ) {
	/**
	 * Increment total post views counter with a 1-hour cookie cooldown.
	 */
	function infinity_track_total_post_views() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$cookie_name = 'viewed_post_' . $post_id;

		if ( ! isset( $_COOKIE[ $cookie_name ] ) ) {
			$count_key = 'post_views_count';
			$count     = (int) get_post_meta( $post_id, $count_key, true );
			update_post_meta( $post_id, $count_key, $count + 1 );

			setcookie( $cookie_name, 'true', time() + HOUR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$_COOKIE[ $cookie_name ] = 'true';
		}
	}
}
add_action( 'template_redirect', 'infinity_track_total_post_views', 20 );

if ( ! function_exists( 'infinity_enqueue_watchtime_script' ) ) {
	/**
	 * Output sendBeacon watch-time tracker script in footer on single posts.
	 */
	function infinity_enqueue_watchtime_script() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$nonce = wp_create_nonce( 'infinity_watchtime_nonce' );
		?>
		<script>
		(function() {
			var startTime = Date.now();
			window.addEventListener( 'beforeunload', function() {
				try {
					var watchTime = Math.floor( ( Date.now() - startTime ) / 1000 );
					var data = new URLSearchParams();
					data.append( 'action', 'infinity_save_watchtime' );
					data.append( 'post_id', '<?php echo absint( $post_id ); ?>' );
					data.append( 'watch_time', watchTime );
					data.append( 'security', '<?php echo esc_js( $nonce ); ?>' );

					navigator.sendBeacon( '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', data );
				} catch ( e ) {}
			} );
		})();
		</script>
		<?php
	}
}
add_action( 'wp_footer', 'infinity_enqueue_watchtime_script' );

if ( ! function_exists( 'infinity_save_watchtime_ajax' ) ) {
	/**
	 * Handle AJAX watch-time tracking payload.
	 */
	function infinity_save_watchtime_ajax() {
		check_ajax_referer( 'infinity_watchtime_nonce', 'security' );

		$post_id    = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$watch_time = isset( $_POST['watch_time'] ) ? absint( $_POST['watch_time'] ) : 0;

		if ( ! $post_id || $watch_time <= 0 || infinity_is_bot() ) {
			wp_send_json_error( 'invalid' );
		}

		$max_daily_watch = 3600;
		$today           = wp_date( 'Y-m-d' );
		$watch_key       = '_infinity_watch_time_' . $today;

		$watchers = get_post_meta( $post_id, $watch_key, true );
		if ( ! is_array( $watchers ) ) {
			$watchers = array();
		}

		$user_ip              = infinity_get_user_ip();
		$current              = isset( $watchers[ $user_ip ] ) ? absint( $watchers[ $user_ip ] ) : 0;
		$watchers[ $user_ip ] = min( $current + $watch_time, $max_daily_watch );

		update_post_meta( $post_id, $watch_key, $watchers );

		wp_send_json_success();
	}
}
add_action( 'wp_ajax_infinity_save_watchtime', 'infinity_save_watchtime_ajax' );
add_action( 'wp_ajax_nopriv_infinity_save_watchtime', 'infinity_save_watchtime_ajax' );


/* ==========================================================================
   3. ADMIN COLUMNS
   ========================================================================== */

if ( ! function_exists( 'infinity_add_post_views_column' ) ) {
	/**
	 * Add analytics columns to the Posts admin list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	function infinity_add_post_views_column( $columns ) {
		$columns['infinity_total_views']  = esc_html__( 'Total Views', 'devnahian' );
		$columns['infinity_today_unique'] = esc_html__( "Today's Unique Views", 'devnahian' );
		$columns['infinity_avg_watch']    = esc_html__( 'Avg Watch Time', 'devnahian' );

		return $columns;
	}
}
add_filter( 'manage_post_posts_columns', 'infinity_add_post_views_column' );

if ( ! function_exists( 'infinity_show_post_views_column' ) ) {
	/**
	 * Render analytics column values on the Posts admin list table.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	function infinity_show_post_views_column( $column, $post_id ) {
		if ( 'infinity_total_views' === $column ) {
			$total = get_post_meta( $post_id, 'post_views_count', true );
			echo esc_html( $total ? absint( $total ) : 0 );
		}

		if ( 'infinity_today_unique' === $column ) {
			$today = wp_date( 'Y-m-d' );
			$views = get_post_meta( $post_id, '_infinity_unique_views_' . $today, true );
			echo esc_html( is_array( $views ) ? count( $views ) : 0 );
		}

		if ( 'infinity_avg_watch' === $column ) {
			echo esc_html( devnahian_format_watch_time( devnahian_get_post_avg_watch_time( $post_id ) ) );
		}
	}
}
add_action( 'manage_post_posts_custom_column', 'infinity_show_post_views_column', 10, 2 );


/* ==========================================================================
   4. ADMIN DASHBOARD MENU & TABS
   ========================================================================== */

if ( ! function_exists( 'infinity_add_views_report_submenu' ) ) {
	/**
	 * Register Analytics submenu under Posts.
	 */
	function infinity_add_views_report_submenu() {
		add_submenu_page(
			'edit.php',
			esc_html__( 'Infinity Analytics', 'devnahian' ),
			esc_html__( 'Analytics', 'devnahian' ),
			'manage_options',
			'today-views-report',
			'infinity_today_views_report_page'
		);
	}
}
add_action( 'admin_menu', 'infinity_add_views_report_submenu' );

if ( ! function_exists( 'infinity_today_views_report_page' ) ) {
	/**
	 * Render the Infinity Analytics admin dashboard page.
	 */
	function infinity_today_views_report_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$today         = wp_date( 'Y-m-d' );
		$default_thumb = get_template_directory_uri() . '/assets/img/default.jpg';

		// Capped at 500 recent posts to prevent memory exhaustion on live servers.
		$all_posts = get_posts(
			array(
				'post_type'   => 'post',
				'post_status' => 'publish',
				'numberposts' => 500,
			)
		);

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'today';

		$tabs = array(
			'today'       => __( 'Today', 'devnahian' ),
			'7days'       => __( 'Last 7 Days', 'devnahian' ),
			'30days'      => __( 'Last 30 Days', 'devnahian' ),
			'reports'     => __( 'Reports', 'devnahian' ),
			'categories'  => __( 'Categories', 'devnahian' ),
			'plugins'     => __( 'Plugins', 'devnahian' ),
			'all_content' => __( 'All Content', 'devnahian' ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Infinity Analytics', 'devnahian' ); ?></h1>
			<p><strong><?php esc_html_e( 'Date:', 'devnahian' ); ?></strong> <?php echo esc_html( $today ); ?></p>
			<h2 class="nav-tab-wrapper">
				<?php foreach ( $tabs as $tab_slug => $tab_label ) : ?>
					<?php
					$tab_url   = add_query_arg(
						array(
							'page' => 'today-views-report',
							'tab'  => $tab_slug,
						),
						admin_url( 'edit.php' )
					);
					$tab_class = ( $active_tab === $tab_slug ) ? 'nav-tab nav-tab-active' : 'nav-tab';
					?>
					<a href="<?php echo esc_url( $tab_url ); ?>" class="<?php echo esc_attr( $tab_class ); ?>">
						<?php echo esc_html( $tab_label ); ?>
					</a>
				<?php endforeach; ?>
			</h2>
			<div class="tab-content" style="margin-top:20px;">
		<?php

		/* ---------- TODAY TAB ---------- */
		if ( 'today' === $active_tab ) {
			$latest_views_arr    = array();
			$top_posts_today_arr = array();
			$total_views         = 0;
			$total_watch         = 0;
			$yesterday           = wp_date( 'Y-m-d', strtotime( '-1 day' ) );
			$y_total_views       = 0;

			foreach ( $all_posts as $post_item ) {
				$views        = get_post_meta( $post_item->ID, '_infinity_unique_views_' . $today, true );
				$views        = is_array( $views ) ? $views : array();
				$total_views += count( $views );

				$watch = get_post_meta( $post_item->ID, '_infinity_watch_time_' . $today, true );
				$watch = is_array( $watch ) ? $watch : array();
				foreach ( $watch as $sec ) {
					$total_watch += min( absint( $sec ), 3600 );
				}

				foreach ( $views as $v ) {
					if ( ! empty( $v['time'] ) ) {
						$latest_views_arr[] = array(
							'post' => $post_item,
							'time' => strtotime( $v['time'] ),
						);
					}
				}

				if ( count( $views ) > 0 ) {
					$avg_watch             = round( array_sum( $watch ) / count( $views ), 1 );
					$top_posts_today_arr[] = array(
						'post'      => $post_item,
						'views'     => count( $views ),
						'avg_watch' => $avg_watch,
					);
				}

				$y_views        = get_post_meta( $post_item->ID, '_infinity_unique_views_' . $yesterday, true );
				$y_views        = is_array( $y_views ) ? $y_views : array();
				$y_total_views += count( $y_views );
			}

			$avg_watch      = $total_views ? ( $total_watch / $total_views ) : 0;
			$percent_change = $y_total_views ? round( ( ( $total_views - $y_total_views ) / $y_total_views ) * 100, 1 ) : 100;
			$trend_icon     = $percent_change >= 0 ? '▲' : '▼';
			$trend_color    = $percent_change >= 0 ? '#27ae60' : '#e74c3c';

			echo '<div style="display:flex;flex-wrap:wrap;gap:15px;margin:20px 0;">';
			$cards = array(
				array( __( 'Today Total Views', 'devnahian' ), esc_html( number_format_i18n( $total_views ) ), '#0073aa' ),
				array( __( 'Average Watch Time', 'devnahian' ), esc_html( devnahian_format_watch_time( $avg_watch ) ), '#16a085' ),
				array( __( 'Yesterday Views', 'devnahian' ), esc_html( number_format_i18n( $y_total_views ) ), '#f39c12' ),
				array(
					__( 'Today vs Yesterday', 'devnahian' ),
					'<span style="color:' . esc_attr( $trend_color ) . ';">' . esc_html( $trend_icon . ' ' . abs( $percent_change ) . '%' ) . '</span>',
					'#333',
				),
			);
			foreach ( $cards as $card ) {
				echo '<div style="flex:1;min-width:180px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.08);text-align:center;">';
				echo '<h3 style="margin:0 0 10px;font-size:16px;">' . esc_html( $card[0] ) . '</h3>';
				echo '<p style="font-size:22px;font-weight:bold;color:' . esc_attr( $card[2] ) . ';">' . wp_kses_post( $card[1] ) . '</p>';
				echo '</div>';
			}
			echo '</div>';

			echo '<h2>' . esc_html__( 'Latest 5 Viewed Posts Today', 'devnahian' ) . '</h2>';
			usort(
				$latest_views_arr,
				function ( $a, $b ) {
					return $b['time'] <=> $a['time'];
				}
			);
			$latest_views_arr = array_slice( $latest_views_arr, 0, 5 );

			echo '<div style="display:flex;flex-wrap:wrap;gap:15px;">';
			foreach ( $latest_views_arr as $item ) {
				$pid   = $item['post']->ID;
				$thumb = get_the_post_thumbnail_url( $pid, 'medium' ) ? get_the_post_thumbnail_url( $pid, 'medium' ) : $default_thumb;
				$avg   = devnahian_format_watch_time( devnahian_get_post_avg_watch_time( $pid ) );
				$last  = wp_date( 'H:i:s', $item['time'] );

				echo '<div style="width:200px;background:#fff;padding:12px;border-radius:10px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.08);">';
				echo '<img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( get_the_title( $pid ) ) . '" style="width:100%;height:120px;object-fit:cover;border-radius:8px;">';
				echo '<p>' . esc_html__( 'Last Viewed:', 'devnahian' ) . ' ' . esc_html( $last ) . '</p>';
				echo '<p>' . esc_html__( 'Avg Watch Time:', 'devnahian' ) . ' ' . esc_html( $avg ) . '</p>';
				echo '</div>';
			}
			echo '</div>';

			echo '<h2>' . esc_html__( 'Top 20 Posts Today', 'devnahian' ) . '</h2>';
			usort(
				$top_posts_today_arr,
				function ( $a, $b ) {
					return $b['views'] <=> $a['views'];
				}
			);
			$top_posts_today_arr = array_slice( $top_posts_today_arr, 0, 20 );

			echo '<div style="display:flex;flex-wrap:wrap;gap:15px;">';
			foreach ( $top_posts_today_arr as $item ) {
				$pid   = $item['post']->ID;
				$thumb = get_the_post_thumbnail_url( $pid, 'medium' ) ? get_the_post_thumbnail_url( $pid, 'medium' ) : $default_thumb;

				echo '<div style="width:200px;background:#fff;padding:12px;border-radius:10px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.08);">';
				echo '<img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( get_the_title( $pid ) ) . '" style="width:100%;height:120px;object-fit:cover;border-radius:8px;">';
				echo '<a href="' . esc_url( get_permalink( $pid ) ) . '" target="_blank" rel="noopener noreferrer" style="display:block;margin:5px 0;font-weight:bold;">' . esc_html( get_the_title( $pid ) ) . '</a>';
				echo '<p>' . esc_html__( 'Views:', 'devnahian' ) . ' ' . absint( $item['views'] ) . '</p>';
				echo '<p>' . esc_html__( 'Avg Watch:', 'devnahian' ) . ' ' . esc_html( devnahian_format_watch_time( $item['avg_watch'] ) ) . '</p>';
				echo '</div>';
			}
			echo '</div>';
		}

		/* ---------- 7 DAYS & 30 DAYS TAB (Cached) ---------- */
		if ( '7days' === $active_tab || '30days' === $active_tab ) {
			$days      = ( '7days' === $active_tab ) ? 7 : 30;
			$cache_key = 'infinity_top_posts_' . $days . '_days';
			$top_posts = get_transient( $cache_key );

			if ( false === $top_posts ) {
				$top_posts = array();

				foreach ( $all_posts as $p ) {
					$pid              = $p->ID;
					$total_views      = 0;
					$total_watch      = 0;
					$prev_total_views = 0;

					for ( $d = 0; $d < $days; $d++ ) {
						$date         = wp_date( 'Y-m-d', strtotime( "-{$d} days" ) );
						$v            = get_post_meta( $pid, '_infinity_unique_views_' . $date, true );
						$w            = get_post_meta( $pid, '_infinity_watch_time_' . $date, true );
						$total_views += is_array( $v ) ? count( $v ) : 0;
						$total_watch += is_array( $w ) ? array_sum( $w ) : 0;
					}

					for ( $d = $days; $d < ( $days * 2 ); $d++ ) {
						$date              = wp_date( 'Y-m-d', strtotime( "-{$d} days" ) );
						$v                 = get_post_meta( $pid, '_infinity_unique_views_' . $date, true );
						$prev_total_views += is_array( $v ) ? count( $v ) : 0;
					}

					if ( $total_views > 0 ) {
						$avg_watch   = round( $total_watch / $total_views, 1 );
						$avg_current = $total_views / $days;
						$avg_prev    = $prev_total_views / $days;

						if ( $avg_prev > 0 ) {
							$change      = round( ( ( $avg_current - $avg_prev ) / $avg_prev ) * 100, 1 );
							$trend_icon  = $change >= 0 ? '▲' : '▼';
							$trend_color = $change >= 0 ? '#27ae60' : '#e74c3c';
							$trend       = '<span style="color:' . esc_attr( $trend_color ) . ';">' . esc_html( $trend_icon . ' ' . abs( $change ) . '%' ) . '</span>';
						} else {
							$trend = '-';
						}

						$top_posts[] = array(
							'id'        => $pid,
							'title'     => $p->post_title,
							'views'     => $total_views,
							'avg_watch' => $avg_watch,
							'trend'     => $trend,
						);
					}
				}

				usort(
					$top_posts,
					function ( $a, $b ) {
						return $b['views'] <=> $a['views'];
					}
				);
				$top_posts = array_slice( $top_posts, 0, 20 );
				set_transient( $cache_key, $top_posts, 15 * MINUTE_IN_SECONDS );
			}

			printf(
				'<h2>' . esc_html__( 'Last %d Days Top 20 Posts', 'devnahian' ) . '</h2>',
				absint( $days )
			);
			echo '<div style="display:flex;flex-wrap:wrap;gap:15px;">';
			foreach ( $top_posts as $item ) {
				$pid   = $item['id'];
				$thumb = get_the_post_thumbnail_url( $pid, 'medium' ) ? get_the_post_thumbnail_url( $pid, 'medium' ) : $default_thumb;

				echo '<div style="width:200px;background:#fff;padding:12px;border-radius:10px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.08);">';
				echo '<img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( $item['title'] ) . '" style="width:100%;height:120px;object-fit:cover;border-radius:8px;">';
				echo '<a href="' . esc_url( get_permalink( $pid ) ) . '" target="_blank" rel="noopener noreferrer" style="display:block;margin:8px 0;font-weight:bold;font-size:15px;color:#333;">' . esc_html( $item['title'] ) . '</a>';
				echo '<p>' . esc_html__( 'Views:', 'devnahian' ) . ' <strong>' . absint( $item['views'] ) . '</strong> ' . wp_kses_post( $item['trend'] ) . '</p>';
				echo '<p>' . esc_html__( 'Avg Watch:', 'devnahian' ) . ' <strong>' . esc_html( devnahian_format_watch_time( $item['avg_watch'] ) ) . '</strong></p>';
				echo '</div>';
			}
			echo '</div>';
		}

		/* ---------- REPORTS TAB ---------- */
		if ( 'reports' === $active_tab ) {
			$thresholds = array( 10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 200, 300, 400, 500, 600, 700, 800, 900, 1000 );
			$cards      = array(
				array(
					'label' => __( 'Total Posts', 'devnahian' ),
					'count' => count( $all_posts ),
				),
			);

			foreach ( $thresholds as $t ) {
				$cards[] = array(
					/* translators: %d: Minimum post views threshold. */
					'label'       => sprintf( __( 'Total %d+ Post Views', 'devnahian' ), $t ),
					'count'       => 0,
					'today_added' => 0,
					'value'       => $t,
				);
			}
			$cards[] = array(
				'label' => __( 'Posts with fewer than 5 Collections', 'devnahian' ),
				'count' => 0,
			);

			$yesterday = wp_date( 'Y-m-d', strtotime( '-1 day' ) );

			foreach ( $all_posts as $p ) {
				$p->infinity_total_meta     = devnahian_get_total_views_by_meta( $p->ID );
				$p->infinity_yesterday_meta = devnahian_get_total_views_by_date( $p->ID, $yesterday );

				$total_today = devnahian_get_total_views_by_date( $p->ID, $today );
				foreach ( $thresholds as $i => $t ) {
					if ( $total_today >= $t ) {
						$cards[ $i + 1 ]['count']++;
					}
					if ( $p->infinity_yesterday_meta < $t && $total_today >= $t ) {
						$cards[ $i + 1 ]['today_added']++;
					}
				}
				if ( devnahian_get_theme_collection_block_count( $p->ID ) < 5 ) {
					$cards[ count( $cards ) - 1 ]['count']++;
				}
			}

			echo '<div style="display:flex;flex-wrap:wrap;gap:15px;margin:20px 0;">';
			$colors = array( '#0073aa', '#1abc9c', '#3498db', '#9b59b6', '#f39c12', '#e67e22', '#e74c3c', '#2ecc71', '#d35400', '#c0392b', '#8e44ad', '#16a085', '#2980b9', '#c0392b', '#8e44ad' );

			foreach ( $cards as $i => $c ) {
				$value = absint( $c['count'] );
				if ( ! empty( $c['today_added'] ) ) {
					$value .= ' <span style="font-size:14px;opacity:.7;">(+' . absint( $c['today_added'] ) . ')</span>';
				}
				$card_color = $colors[ $i % count( $colors ) ];
				echo '<div style="flex:1;min-width:180px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08);text-align:center;">';
				echo '<h3 style="margin-bottom:10px;">' . esc_html( $c['label'] ) . '</h3>';
				echo '<p style="font-size:22px;font-weight:bold;color:' . esc_attr( $card_color ) . ';">' . wp_kses_post( $value ) . '</p>';
				echo '</div>';
			}
			echo '</div>';

			$today_rank_posts = $all_posts;
			usort(
				$today_rank_posts,
				function ( $a, $b ) {
					return $b->infinity_total_meta <=> $a->infinity_total_meta;
				}
			);

			$today_rank_map = array();
			foreach ( $today_rank_posts as $index => $p ) {
				$today_rank_map[ $p->ID ] = $index + 1;
			}

			$yesterday_rank_posts = $all_posts;
			usort(
				$yesterday_rank_posts,
				function ( $a, $b ) {
					return $b->infinity_yesterday_meta <=> $a->infinity_yesterday_meta;
				}
			);

			$yesterday_rank_map = array();
			foreach ( $yesterday_rank_posts as $index => $p ) {
				$yesterday_rank_map[ $p->ID ] = $index + 1;
			}

			echo '<h2>' . esc_html__( 'All Posts by Views', 'devnahian' ) . '</h2>';
			echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
			echo '<th>' . esc_html__( 'Post Title', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Total Views', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( "Today's Views", 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( "Yesterday's Views", 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Last 7 Days Views', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Ranking', 'devnahian' ) . '</th>';
			echo '</tr></thead><tbody>';

			foreach ( $today_rank_posts as $post_row ) {
				$total       = $post_row->infinity_total_meta;
				$today_v     = devnahian_get_todays_views( $post_row->ID );
				$yesterday_v = devnahian_get_yesterdays_views( $post_row->ID );

				$week_total = 0;
				for ( $i = 0; $i < 7; $i++ ) {
					$date = wp_date( 'Y-m-d', strtotime( "-{$i} days" ) );
					$v    = get_post_meta( $post_row->ID, '_infinity_unique_views_' . $date, true );
					if ( is_array( $v ) ) {
						$week_total += count( $v );
					}
				}

				$today_rank       = isset( $today_rank_map[ $post_row->ID ] ) ? $today_rank_map[ $post_row->ID ] : null;
				$yesterday_rank   = isset( $yesterday_rank_map[ $post_row->ID ] ) ? $yesterday_rank_map[ $post_row->ID ] : null;
				$rank_change_html = '<span style="color:#999;">—</span>';
				$top10_badge      = '';

				if ( $today_rank && $yesterday_rank ) {
					$diff = $yesterday_rank - $today_rank;
					if ( $diff > 0 ) {
						$rank_change_html = '<span style="color:#27ae60;font-weight:bold;">▲ +' . absint( $diff ) . '</span>';
					} elseif ( $diff < 0 ) {
						$rank_change_html = '<span style="color:#e74c3c;font-weight:bold;">▼ ' . absint( abs( $diff ) ) . '</span>';
					}
				}

				if ( $today_rank <= 10 && ( null === $yesterday_rank || $yesterday_rank > 10 ) ) {
					$top10_badge = ' <span style="background:#f1c40f;color:#000;padding:2px 6px;border-radius:10px;font-size:11px;font-weight:bold;">TOP 10</span>';
				}

				echo '<tr>';
				echo '<td><a target="_blank" rel="noopener noreferrer" href="' . esc_url( get_permalink( $post_row->ID ) ) . '">' . esc_html( $post_row->post_title ) . '</a></td>';
				echo '<td>' . absint( $total ) . '</td>';
				echo '<td>' . ( $today_v >= 20 ? '<span style="background:#ff6347;color:#fff;padding:3px 8px;border-radius:12px;font-size:12px;">' . absint( $today_v ) . '</span>' : absint( $today_v ) ) . '</td>';
				echo '<td>' . absint( $yesterday_v ) . '</td>';
				echo '<td>' . ( $week_total >= 50 ? '<span style="background:#1abc9c;color:#fff;padding:3px 8px;border-radius:12px;font-size:12px;">' . absint( $week_total ) . '</span>' : absint( $week_total ) ) . '</td>';
				echo '<td><strong>#' . absint( $today_rank ) . '</strong> ' . wp_kses_post( $rank_change_html . $top10_badge ) . '</td>';
				echo '</tr>';
			}
			echo '</tbody></table>';
		}

		/* ---------- CATEGORIES TAB (Cached) ---------- */
		if ( 'categories' === $active_tab ) {
			$cache_key       = 'infinity_cat_stats_cache';
			$categories_data = get_transient( $cache_key );

			if ( false === $categories_data ) {
				$categories      = get_categories( array( 'hide_empty' => false ) );
				$categories_data = array();
				$yesterday       = wp_date( 'Y-m-d', strtotime( '-1 day' ) );

				foreach ( $categories as $cat ) {
					$cat_posts        = get_posts(
						array(
							'category'    => $cat->term_id,
							'numberposts' => -1,
						)
					);
					$today_total      = 0;
					$yesterday_total  = 0;
					$week_total       = 0;
					$prev_week_total  = 0;
					$month_total      = 0;
					$prev_month_total = 0;
					$best_post        = array(
						'title' => '',
						'views' => 0,
					);

					foreach ( $cat_posts as $p ) {
						$t_meta           = get_post_meta( $p->ID, '_infinity_unique_views_' . $today, true );
						$y_meta           = get_post_meta( $p->ID, '_infinity_unique_views_' . $yesterday, true );
						$today_total     += is_array( $t_meta ) ? count( $t_meta ) : 0;
						$yesterday_total += is_array( $y_meta ) ? count( $y_meta ) : 0;

						$month_count = 0;
						for ( $i = 0; $i < 60; $i++ ) {
							$date   = wp_date( 'Y-m-d', strtotime( "-{$i} days" ) );
							$d_meta = get_post_meta( $p->ID, '_infinity_unique_views_' . $date, true );
							$c      = is_array( $d_meta ) ? count( $d_meta ) : 0;

							if ( $i < 7 ) {
								$week_total += $c;
							} elseif ( $i < 14 ) {
								$prev_week_total += $c;
							}

							if ( $i < 30 ) {
								$month_total += $c;
								$month_count += $c;
							} else {
								$prev_month_total += $c;
							}
						}

						if ( $month_count > $best_post['views'] ) {
							$best_post['views'] = $month_count;
							$best_post['title'] = get_the_title( $p->ID );
						}
					}

					$categories_data[] = array(
						'name'          => $cat->name,
						'today_total'   => $today_total,
						'today_percent' => $yesterday_total ? round( ( ( $today_total - $yesterday_total ) / $yesterday_total ) * 100, 1 ) : ( $today_total ? 100 : 0 ),
						'week_total'    => $week_total,
						'week_percent'  => $prev_week_total ? round( ( ( $week_total - $prev_week_total ) / $prev_week_total ) * 100, 1 ) : ( $week_total ? 100 : 0 ),
						'month_total'   => $month_total,
						'month_percent' => $prev_month_total ? round( ( ( $month_total - $prev_month_total ) / $prev_month_total ) * 100, 1 ) : ( $month_total ? 100 : 0 ),
						'best_post'     => $best_post['title'],
					);
				}

				usort(
					$categories_data,
					function ( $a, $b ) {
						return $b['today_total'] <=> $a['today_total'];
					}
				);
				set_transient( $cache_key, $categories_data, 15 * MINUTE_IN_SECONDS );
			}

			echo '<h2>' . esc_html__( 'Category Analytics & Comparison', 'devnahian' ) . '</h2>';
			echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
			echo '<th>' . esc_html__( 'Category Name', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Today Views', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Last 7 Days', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Last 30 Days', 'devnahian' ) . '</th>';
			echo '<th>' . esc_html__( 'Best Post', 'devnahian' ) . '</th>';
			echo '</tr></thead><tbody>';

			foreach ( $categories_data as $c ) {
				echo '<tr>';
				echo '<td>' . esc_html( $c['name'] ) . '</td>';
				echo '<td style="color:' . ( $c['today_percent'] >= 0 ? 'green' : 'red' ) . ';">' . absint( $c['today_total'] ) . ' ' . esc_html( ( $c['today_percent'] >= 0 ? '▲' : '▼' ) . ' ' . abs( $c['today_percent'] ) . '%' ) . '</td>';
				echo '<td style="color:' . ( $c['week_percent'] >= 0 ? 'green' : 'red' ) . ';">' . absint( $c['week_total'] ) . ' ' . esc_html( ( $c['week_percent'] >= 0 ? '▲' : '▼' ) . ' ' . abs( $c['week_percent'] ) . '%' ) . '</td>';
				echo '<td style="color:' . ( $c['month_percent'] >= 0 ? 'green' : 'red' ) . ';">' . absint( $c['month_total'] ) . ' ' . esc_html( ( $c['month_percent'] >= 0 ? '▲' : '▼' ) . ' ' . abs( $c['month_percent'] ) . '%' ) . '</td>';
				echo '<td>' . esc_html( $c['best_post'] ) . '</td>';
				echo '</tr>';
			}
			echo '</tbody></table>';
		}

		/* ---------- PLUGINS TAB ---------- */
		if ( 'plugins' === $active_tab ) {
			$username         = 'nahian91';
			$cache_key        = 'wp_org_stats_full_' . $username;
			$plugin_data_list = get_transient( $cache_key );

			if ( false === $plugin_data_list ) {
				$list_url      = add_query_arg(
					array(
						'action'            => 'query_plugins',
						'request[author]'   => $username,
						'request[per_page]' => 100,
					),
					'https://api.wordpress.org/plugins/info/1.2/'
				);
				$list_response = wp_remote_get( $list_url, array( 'timeout' => 10 ) );

				if ( ! is_wp_error( $list_response ) ) {
					$list_data        = json_decode( wp_remote_retrieve_body( $list_response ) );
					$plugin_data_list = array();

					if ( ! empty( $list_data->plugins ) ) {
						foreach ( $list_data->plugins as $plugin ) {
							$stats_url      = add_query_arg(
								array(
									'slug'  => $plugin->slug,
									'limit' => 3,
								),
								'https://api.wordpress.org/stats/plugin/1.0/downloads.php'
							);
							$stats_response  = wp_remote_get( $stats_url, array( 'timeout' => 10 ) );
							$today_count     = 0;
							$yesterday_count = 0;

							if ( ! is_wp_error( $stats_response ) ) {
								$stats_raw = json_decode( wp_remote_retrieve_body( $stats_response ), true );
								if ( ! empty( $stats_raw ) && is_array( $stats_raw ) ) {
									krsort( $stats_raw );
									$counts          = array_values( $stats_raw );
									$today_count     = isset( $counts[0] ) ? (int) $counts[0] : 0;
									$yesterday_count = isset( $counts[1] ) ? (int) $counts[1] : 0;
								}
							}

							$plugin_data_list[] = array(
								'name'      => $plugin->name,
								'slug'      => $plugin->slug,
								'today'     => $today_count,
								'yesterday' => $yesterday_count,
								'all_time'  => $plugin->downloaded,
								'active'    => $plugin->active_installs,
							);
						}

						usort(
							$plugin_data_list,
							function ( $a, $b ) {
								return $b['today'] <=> $a['today'];
							}
						);
						set_transient( $cache_key, $plugin_data_list, 12 * HOUR_IN_SECONDS );
					}
				}
			}

			if ( ! empty( $plugin_data_list ) ) {
				printf(
					'<h2>' . esc_html__( 'Plugin Performance: %s', 'devnahian' ) . '</h2>',
					esc_html( $username )
				);
				echo '<table class="wp-list-table widefat fixed striped" style="margin-top:20px;"><thead><tr>';
				echo '<th>' . esc_html__( 'Plugin Name', 'devnahian' ) . '</th>';
				echo '<th>' . esc_html__( 'Today', 'devnahian' ) . '</th>';
				echo '<th>' . esc_html__( 'Yesterday', 'devnahian' ) . '</th>';
				echo '<th>' . esc_html__( 'Trend', 'devnahian' ) . '</th>';
				echo '<th>' . esc_html__( 'Active Installs', 'devnahian' ) . '</th>';
				echo '<th>' . esc_html__( 'All Time', 'devnahian' ) . '</th>';
				echo '</tr></thead><tbody>';

				foreach ( $plugin_data_list as $plugin ) {
					$diff       = $plugin['today'] - $plugin['yesterday'];
					$trend_html = '<span style="color:#999;">—</span>';
					if ( $diff > 0 ) {
						$pct        = ( $plugin['yesterday'] > 0 ) ? round( ( $diff / $plugin['yesterday'] ) * 100 ) : 100;
						$trend_html = '<span style="color:#46b450; font-weight:bold;">▲ ' . absint( $pct ) . '%</span> <small>(+' . absint( $diff ) . ')</small>';
					} elseif ( $diff < 0 ) {
						$pct        = ( $plugin['yesterday'] > 0 ) ? abs( round( ( $diff / $plugin['yesterday'] ) * 100 ) ) : 0;
						$trend_html = '<span style="color:#dc3232; font-weight:bold;">▼ ' . absint( $pct ) . '%</span> <small>(' . (int) $diff . ')</small>';
					}

					$plugin_url = 'https://wordpress.org/plugins/' . rawurlencode( $plugin['slug'] ) . '/';

					echo '<tr>';
					echo '<td><strong><a href="' . esc_url( $plugin_url ) . '" target="_blank" rel="noopener noreferrer" style="text-decoration:none;">' . esc_html( $plugin['name'] ) . '</a></strong></td>';
					echo '<td style="font-size:1.1em;font-weight:bold;color:#2271b1;">' . esc_html( number_format_i18n( $plugin['today'] ) ) . '</td>';
					echo '<td>' . esc_html( number_format_i18n( $plugin['yesterday'] ) ) . '</td>';
					echo '<td>' . wp_kses_post( $trend_html ) . '</td>';
					echo '<td>' . ( is_numeric( $plugin['active'] ) ? esc_html( number_format_i18n( $plugin['active'] ) ) : esc_html( $plugin['active'] ) ) . '</td>';
					echo '<td>' . esc_html( number_format_i18n( $plugin['all_time'] ) ) . '</td>';
					echo '</tr>';
				}
				echo '</tbody></table>';
				echo '<p style="color:#777; font-size:11px; margin-top:10px;">' . esc_html__( 'Data is synced with WordPress.org and cached for 12 hours.', 'devnahian' ) . '</p>';
			} else {
				printf(
					'<p>' . esc_html__( 'No plugins found for user %s or unable to connect to API.', 'devnahian' ) . '</p>',
					'<strong>' . esc_html( $username ) . '</strong>'
				);
			}
		}

		/* ---------- ALL CONTENT TAB (Cached) ---------- */
		if ( 'all_content' === $active_tab ) {
			$cache_key   = 'infinity_all_content_stats';
			$html_output = get_transient( $cache_key );

			if ( false === $html_output ) {
				$excluded_types = array( 'post', 'course' );
				$post_types     = get_post_types( array( 'public' => true ), 'names' );
				$post_types     = array_diff( $post_types, $excluded_types );

				$items = get_posts(
					array(
						'post_type'   => $post_types,
						'post_status' => 'publish',
						'numberposts' => 500,
					)
				);

				if ( empty( $items ) ) {
					$html_output = '<p>' . esc_html__( 'No data available.', 'devnahian' ) . '</p>';
				} else {
					$yesterday_str = wp_date( 'Y-m-d', strtotime( '-1 day' ) );

					foreach ( $items as $item ) {
						$item->total_views = absint( devnahian_get_total_views_by_meta( $item->ID ) );
					}
					usort(
						$items,
						function ( $a, $b ) {
							return $b->total_views <=> $a->total_views;
						}
					);

					$html_output  = '<h2>' . esc_html__( 'All Content Analytics (Excluding Posts)', 'devnahian' ) . '</h2>';
					$html_output .= '<table class="wp-list-table widefat fixed striped"><thead><tr>';
					$html_output .= '<th style="width: 30%;">' . esc_html__( 'Title', 'devnahian' ) . '</th>';
					$html_output .= '<th>' . esc_html__( 'Type', 'devnahian' ) . '</th>';
					$html_output .= '<th>' . esc_html__( 'Total Views', 'devnahian' ) . '</th>';
					$html_output .= '<th>' . esc_html__( 'Today', 'devnahian' ) . '</th>';
					$html_output .= '<th>' . esc_html__( 'Yesterday', 'devnahian' ) . '</th>';
					$html_output .= '<th>' . esc_html__( 'Last 7 Days', 'devnahian' ) . '</th>';
					$html_output .= '</tr></thead><tbody>';

					foreach ( $items as $item ) {
						$post_type_obj = get_post_type_object( $item->post_type );
						$type_label    = ( $post_type_obj && isset( $post_type_obj->labels->singular_name ) ) ? $post_type_obj->labels->singular_name : $item->post_type;
						$today_v       = get_post_meta( $item->ID, '_infinity_unique_views_' . $today, true );
						$yesterday_v   = get_post_meta( $item->ID, '_infinity_unique_views_' . $yesterday_str, true );

						$week_total = 0;
						for ( $i = 0; $i < 7; $i++ ) {
							$v = get_post_meta( $item->ID, '_infinity_unique_views_' . wp_date( 'Y-m-d', strtotime( "-{$i} days" ) ), true );
							if ( is_array( $v ) ) {
								$week_total += count( $v );
							}
						}

						$html_output .= '<tr>';
						$html_output .= '<td><strong><a target="_blank" rel="noopener noreferrer" href="' . esc_url( get_permalink( $item->ID ) ) . '">' . esc_html( $item->post_title ) . '</a></strong></td>';
						$html_output .= '<td><span class="badge">' . esc_html( $type_label ) . '</span></td>';
						$html_output .= '<td><strong>' . esc_html( number_format_i18n( $item->total_views ) ) . '</strong></td>';
						$html_output .= '<td>' . esc_html( number_format_i18n( is_array( $today_v ) ? count( $today_v ) : 0 ) ) . '</td>';
						$html_output .= '<td>' . esc_html( number_format_i18n( is_array( $yesterday_v ) ? count( $yesterday_v ) : 0 ) ) . '</td>';
						$html_output .= '<td>' . esc_html( number_format_i18n( $week_total ) ) . '</td>';
						$html_output .= '</tr>';
					}
					$html_output .= '</tbody></table>';
				}

				set_transient( $cache_key, $html_output, 15 * MINUTE_IN_SECONDS );
			}

			echo wp_kses_post( $html_output );
		}

		echo '</div></div>';
	}
}