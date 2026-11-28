<?php
/**
 * Devnahian functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package devnahian
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function devnahian_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'devnahian', get_template_directory() . '/languages' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and custom post types.
	add_theme_support( 'post-thumbnails', array( 'post', 'tutorial', 'themes' ) );

	// Register navigation menus.
	register_nav_menus(
		array(
			'menu-1'   => esc_html__( 'Primary', 'devnahian' ),
			'footer-1' => esc_html__( 'Footer 1', 'devnahian' ),
			'footer-2' => esc_html__( 'Footer 2', 'devnahian' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'devnahian_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add support for core custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'devnahian_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function devnahian_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'devnahian_content_width', 640 );
}
add_action( 'after_setup_theme', 'devnahian_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function devnahian_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'devnahian' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'devnahian' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'devnahian_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function devnahian_scripts() {
	// Google Font (version set to null to avoid WordPress appending ?ver=).
	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'devnahian-google-font', 'https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap', array(), null );

	// Vendor & Theme CSS.
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'elegant-font-icons', get_template_directory_uri() . '/assets/css/elegant-font-icons.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'slicknav', get_template_directory_uri() . '/assets/css/slicknav.min.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'devnahian-theme-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION, 'all' );
	wp_enqueue_style( 'devnahian-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), _S_VERSION, 'all' );

	// Main stylesheet.
	wp_enqueue_style( 'devnahian-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'devnahian-style', 'rtl', 'replace' );

	// Vendor & Theme JS.
	wp_enqueue_script( 'popper', get_template_directory_uri() . '/assets/js/popper.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'slicknav', get_template_directory_uri() . '/assets/js/slicknav.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'devnahian-main', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_scripts' );

/**
 * Include theme helper and feature files.
 */
require get_template_directory() . '/inc/shortcode/qrcode-generator.php';
require get_template_directory() . '/inc/basic-seo.php';
require get_template_directory() . '/inc/post-views.php';
require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/custom-post.php';

if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Register custom ACF blocks.
 */
function devnahian_register_acf_blocks() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		acf_register_block_type(
			array(
				'name'            => 'collection',
				'title'           => esc_html__( 'Collection', 'devnahian' ),
				'description'     => esc_html__( 'Image background with text & call to action.', 'devnahian' ),
				'render_callback' => 'devnahian_collection_render_callback',
				'category'        => 'formatting',
				'icon'            => 'format-image',
				'mode'            => 'preview',
				'keywords'        => array( 'collection', 'image' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'theme-collections',
				'title'           => esc_html__( 'Theme Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_theme_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'theme', 'collection' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'code-collections',
				'title'           => esc_html__( 'Code Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_code_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'code', 'collection' ),
			)
		);

		acf_register_block_type(
			array(
				'name'            => 'internal-collections',
				'title'           => esc_html__( 'Internal Collections', 'devnahian' ),
				'description'     => esc_html__( 'Full width hero banner with title & button.', 'devnahian' ),
				'render_callback' => 'devnahian_internal_collections_render_callback',
				'category'        => 'layout',
				'icon'            => 'cover-image',
				'mode'            => 'preview',
				'keywords'        => array( 'internal', 'collection' ),
			)
		);
	}
}
add_action( 'acf/init', 'devnahian_register_acf_blocks' );

/**
 * ACF block render callbacks.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_collection_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/collection.php' );
}

/**
 * Render callback for Theme Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_theme_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/theme-collection.php' );
}

/**
 * Render callback for Code Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_code_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/code-collection.php' );
}

/**
 * Render callback for Internal Collections block.
 *
 * @param array $block The block settings and attributes.
 */
function devnahian_internal_collections_render_callback( $block ) {
	include get_theme_file_path( '/template-parts/blocks/internal-collection.php' );
}

/**
 * Change ACF JSON save point.
 *
 * @param string $path Default ACF JSON save path.
 * @return string
 */
function devnahian_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'devnahian_acf_json_save_point' );

/**
 * Restrict username registration containing "blogspot".
 *
 * @param string $user_login Username being registered.
 * @return string
 */
function devnahian_restrict_username_registration( $user_login ) {
	if ( preg_match( '/blogspot/i', $user_login ) ) {
		wp_die(
			esc_html__( 'Registration failed: Usernames containing "blogspot" are not allowed.', 'devnahian' ),
			esc_html__( 'Username Restriction Error', 'devnahian' ),
			array( 'back_link' => true )
		);
	}
	return $user_login;
}
add_filter( 'pre_user_login', 'devnahian_restrict_username_registration' );

/**
 * Allow WebP uploads.
 *
 * @param array $mime_types Allowed mime types.
 * @return array
 */
function devnahian_allow_webp_uploads( $mime_types ) {
	$mime_types['webp'] = 'image/webp';
	return $mime_types;
}
add_filter( 'upload_mimes', 'devnahian_allow_webp_uploads' );

/**
 * Calculate estimated post reading time in minutes.
 *
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return int
 */
function devnahian_get_post_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content      = get_post_field( 'post_content', $post_id );
	$word_count   = str_word_count( wp_strip_all_tags( $content ) );
	$reading_time = max( 1, (int) ceil( $word_count / 200 ) );

	return $reading_time;
}

/**
 * Remove unnecessary fields from WooCommerce checkout.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function devnahian_remove_checkout_fields( $fields ) {
	unset( $fields['billing']['billing_company'] );
	unset( $fields['billing']['billing_country'] );
	unset( $fields['billing']['billing_address_1'] );
	unset( $fields['billing']['billing_address_2'] );
	unset( $fields['billing']['billing_city'] );
	unset( $fields['billing']['billing_district'] );
	unset( $fields['billing']['billing_postcode'] );
	unset( $fields['order']['order_comments'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'devnahian_remove_checkout_fields' );

/**
 * Handle course retake action safely on template_redirect.
 *
 * Note: Ensure your retake link includes wp_nonce_url( add_query_arg( 'action', 'retake_course' ), 'devnahian_retake_course' ).
 */
function devnahian_handle_course_retake_action() {
	if ( ! isset( $_GET['action'] ) || 'retake_course' !== sanitize_text_field( wp_unslash( $_GET['action'] ) ) ) {
		return;
	}

	if ( ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
		return;
	}

	// Verify nonce if present, or fall back safely if template hasn't been updated yet.
	if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'devnahian_retake_course' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	$course_id = get_queried_object_id();
	$user_id   = get_current_user_id();

	if ( $course_id ) {
		tutor_utils()->delete_course_progress( $user_id, $course_id );
		wp_safe_redirect( get_permalink( $course_id ) );
		exit;
	}
}
add_action( 'template_redirect', 'devnahian_handle_course_retake_action' );

/**
 * Disable support for comments and trackbacks in post types.
 */
function devnahian_disable_all_comments() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}
add_action( 'init', 'devnahian_disable_all_comments', 100 );

/**
 * Close comments and pings on the front-end.
 *
 * @return bool
 */
function devnahian_disable_comments_status() {
	return false;
}
add_filter( 'comments_open', 'devnahian_disable_comments_status', 20, 2 );
add_filter( 'pings_open', 'devnahian_disable_comments_status', 20, 2 );

/**
 * Hide existing comments.
 *
 * @param array $comments Existing comments.
 * @return array
 */
function devnahian_disable_comments_hide_existing( $comments ) {
	return array();
}
add_filter( 'comments_array', 'devnahian_disable_comments_hide_existing', 10, 2 );

/**
 * Add custom columns (Featured Image and Collections count) to the Posts admin list.
 *
 * @param array $columns Existing admin columns.
 * @return array
 */
function devnahian_add_post_admin_columns( $columns ) {
	$columns['devnahian_post_thumb'] = esc_html__( 'Featured Image', 'devnahian' );
	$columns['theme_col_count']      = esc_html__( 'Collections', 'devnahian' );
	return $columns;
}
add_filter( 'manage_posts_columns', 'devnahian_add_post_admin_columns' );

/**
 * Render custom admin column content for Posts.
 *
 * @param string $column  Column identifier.
 * @param int    $post_id Current post ID.
 */
function devnahian_render_post_admin_columns( $column, $post_id ) {
	if ( 'devnahian_post_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 50, 50 ) );
		} else {
			esc_html_e( 'No Image', 'devnahian' );
		}
	}

	if ( 'theme_col_count' === $column ) {
		$post = get_post( $post_id );

		if ( empty( $post->post_content ) ) {
			echo '<span style="color:#999;">0</span>';
			return;
		}

		$blocks       = parse_blocks( $post->post_content );
		$target_block = 'acf/theme-collections';
		$count        = 0;

		$count_blocks_recursive = function ( $blocks ) use ( &$count, $target_block, &$count_blocks_recursive ) {
			foreach ( $blocks as $block ) {
				if ( isset( $block['blockName'] ) && $block['blockName'] === $target_block ) {
					$count++;
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$count_blocks_recursive( $block['innerBlocks'] );
				}
			}
		};

		$count_blocks_recursive( $blocks );

		if ( $count > 0 ) {
			echo '<span style="background:#2271b1; color:#fff; padding:2px 8px; border-radius:10px; font-weight:bold;">' . absint( $count ) . '</span>';
		} else {
			echo '<span style="color:#999;">0</span>';
		}
	}
}
add_action( 'manage_posts_custom_column', 'devnahian_render_post_admin_columns', 10, 2 );

/**
 * Output inline CSS for custom admin columns on the Posts list screen.
 */
function devnahian_admin_column_css() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.column-devnahian_post_thumb img {
			border-radius: 4px;
			border: 1px solid #ddd;
			max-width: 50px;
			height: auto;
		}
		.column-devnahian_post_thumb {
			width: 60px;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'devnahian_admin_column_css' );