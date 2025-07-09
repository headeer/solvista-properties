<?php
/**
 * Theme functions and definitions.
 *
 * Sets up the theme and provides some helper functions
 *
 * When using a child theme (see http://codex.wordpress.org/Theme_Development
 * and http://codex.wordpress.org/Child_Themes), you can override certain
 * functions (those wrapped in a function_exists() call) by defining them first
 * in your child theme's functions.php file. The child theme's functions.php
 * file is included before the parent theme's file, so the child theme
 * functions would be used.
 *
 *
 * For more information on hooks, actions, and filters,
 * see http://codex.wordpress.org/Plugin_API
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
	exit;
}

// Core Constants.
define('OCEANWP_THEME_DIR', get_template_directory());
define('OCEANWP_THEME_URI', get_template_directory_uri());

/**
 * OceanWP theme class
 */
final class OCEANWP_Theme_Class
{

	/**
	 * Main Theme Class Constructor
	 *
	 * @since   1.0.0
	 */
	public function __construct()
	{
		// Migrate
		$this->migration();

		// Define theme constants.
		$this->oceanwp_constants();

		// Load required files.
		$this->oceanwp_has_setup();

		// Load framework classes.
		add_action('after_setup_theme', array('OCEANWP_Theme_Class', 'classes'), 4);

		// Setup theme => add_theme_support, register_nav_menus, load_theme_textdomain, etc.
		add_action('after_setup_theme', array('OCEANWP_Theme_Class', 'theme_setup'), 10);

		// register sidebar widget areas.
		add_action('widgets_init', array('OCEANWP_Theme_Class', 'register_sidebars'));

		// Registers theme_mod strings into Polylang.
		if (class_exists('Polylang')) {
			add_action('after_setup_theme', array('OCEANWP_Theme_Class', 'polylang_register_string'));
		}

		/** Admin only actions */
		if (is_admin()) {

			// Load scripts in the WP admin.
			add_action('admin_enqueue_scripts', array('OCEANWP_Theme_Class', 'admin_scripts'));

			// Outputs custom CSS for the admin.
			add_action('admin_head', array('OCEANWP_Theme_Class', 'admin_inline_css'));

			/** Non Admin actions */
		} else {
			// Load theme js.
			add_action('wp_enqueue_scripts', array('OCEANWP_Theme_Class', 'theme_js'));

			// Load theme CSS.
			add_action('wp_enqueue_scripts', array('OCEANWP_Theme_Class', 'theme_css'));

			// Load his file in last.
			add_action('wp_enqueue_scripts', array('OCEANWP_Theme_Class', 'custom_style_css'), 9999);

			// Remove Customizer CSS script from Front-end.
			add_action('init', array('OCEANWP_Theme_Class', 'remove_customizer_custom_css'));

			// Add a pingback url auto-discovery header for singularly identifiable articles.
			add_action('wp_head', array('OCEANWP_Theme_Class', 'pingback_header'), 1);

			// Add meta viewport tag to header.
			add_action('wp_head', array('OCEANWP_Theme_Class', 'meta_viewport'), 1);

			// Add an X-UA-Compatible header.
			add_filter('wp_headers', array('OCEANWP_Theme_Class', 'x_ua_compatible_headers'));

			// Outputs custom CSS to the head.
			add_action('wp_head', array('OCEANWP_Theme_Class', 'custom_css'), 999);

			// Minify the WP custom CSS because WordPress doesn't do it by default.
			add_filter('wp_get_custom_css', array('OCEANWP_Theme_Class', 'minify_custom_css'));

			// Alter the search posts per page.
			add_action('pre_get_posts', array('OCEANWP_Theme_Class', 'search_posts_per_page'));

			// Alter WP categories widget to display count inside a span.
			add_filter('wp_list_categories', array('OCEANWP_Theme_Class', 'wp_list_categories_args'));

			// Add a responsive wrapper to the WordPress oembed output.
			add_filter('embed_oembed_html', array('OCEANWP_Theme_Class', 'add_responsive_wrap_to_oembeds'), 99, 4);

			// Adds classes the post class.
			add_filter('post_class', array('OCEANWP_Theme_Class', 'post_class'));

			// Add schema markup to the authors post link.
			add_filter('the_author_posts_link', array('OCEANWP_Theme_Class', 'the_author_posts_link'));

			// Add support for Elementor Pro locations.
			add_action('elementor/theme/register_locations', array('OCEANWP_Theme_Class', 'register_elementor_locations'));

			// Remove the default lightbox script for the beaver builder plugin.
			add_filter('fl_builder_override_lightbox', array('OCEANWP_Theme_Class', 'remove_bb_lightbox'));

			add_filter('ocean_enqueue_generated_files', '__return_false');
		}
	}

	/**
	 * Migration Functinality
	 *
	 * @since   1.0.0
	 */
	public static function migration()
	{
		if (get_theme_mod('ocean_disable_emoji', false)) {
			set_theme_mod('ocean_performance_emoji', 'disabled');
		}

		if (get_theme_mod('ocean_disable_lightbox', false)) {
			set_theme_mod('ocean_performance_lightbox', 'disabled');
		}
	}

	/**
	 * Define Constants
	 *
	 * @since   1.0.0
	 */
	public static function oceanwp_constants()
	{

		$version = self::theme_version();

		// Theme version.
		define('OCEANWP_THEME_VERSION', $version);

		// Javascript and CSS Paths.
		define('OCEANWP_JS_DIR_URI', OCEANWP_THEME_URI . '/assets/js/');
		define('OCEANWP_CSS_DIR_URI', OCEANWP_THEME_URI . '/assets/css/');

		// Include Paths.
		define('OCEANWP_INC_DIR', OCEANWP_THEME_DIR . '/inc/');
		define('OCEANWP_INC_DIR_URI', OCEANWP_THEME_URI . '/inc/');

		// Check if plugins are active.
		define('OCEAN_EXTRA_ACTIVE', class_exists('Ocean_Extra'));
		define('OCEANWP_STICKY_HEADER_ACTIVE', class_exists('Ocean_Sticky_Header'));
		define('OCEANWP_STICKY_FOOTER_ACTIVE', class_exists('Ocean_Sticky_Footer'));
		define('OCEANWP_ECOMM_ACTIVE', class_exists('Ocean_eCommerce'));
		define('OCEANWP_ELEMENTOR_ACTIVE', class_exists('Elementor\Plugin'));
		define('OCEANWP_BEAVER_BUILDER_ACTIVE', class_exists('FLBuilder'));
		define('OCEANWP_WOOCOMMERCE_ACTIVE', class_exists('WooCommerce'));
		define('OCEANWP_EDD_ACTIVE', class_exists('Easy_Digital_Downloads'));
		define('OCEANWP_LIFTERLMS_ACTIVE', class_exists('LifterLMS'));
		define('OCEANWP_ALNP_ACTIVE', class_exists('Auto_Load_Next_Post'));
		define('OCEANWP_LEARNDASH_ACTIVE', class_exists('SFWD_LMS'));
	}

	/**
	 * Load all core theme function files
	 *
	 * @since 1.0.0oceanwp_has_setup
	 */
	public static function oceanwp_has_setup()
	{

		$dir = OCEANWP_INC_DIR;

		require_once $dir . 'helpers.php';
		require_once $dir . 'header-content.php';
		require_once $dir . 'oceanwp-strings.php';
		require_once $dir . 'oceanwp-svg.php';
		require_once $dir . 'oceanwp-theme-icons.php';
		require_once $dir . 'template-helpers.php';
		require_once $dir . 'customizer/webfonts.php';
		require_once $dir . 'walker/init.php';
		require_once $dir . 'walker/menu-walker.php';
		require_once $dir . 'third/class-gutenberg.php';
		require_once $dir . 'third/class-elementor.php';
		require_once $dir . 'third/class-beaver-themer.php';
		require_once $dir . 'third/class-bbpress.php';
		require_once $dir . 'third/class-buddypress.php';
		require_once $dir . 'third/class-lifterlms.php';
		require_once $dir . 'third/class-learndash.php';
		require_once $dir . 'third/class-sensei.php';
		require_once $dir . 'third/class-social-login.php';
		require_once $dir . 'third/class-amp.php';
		require_once $dir . 'third/class-pwa.php';

		// WooCommerce.
		if (OCEANWP_WOOCOMMERCE_ACTIVE) {
			require_once $dir . 'woocommerce/woocommerce-config.php';
		}

		// Easy Digital Downloads.
		if (OCEANWP_EDD_ACTIVE) {
			require_once $dir . 'edd/edd-config.php';
		}

	}

	/**
	 * Returns current theme version
	 *
	 * @since   1.0.0
	 */
	public static function theme_version()
	{

		// Get theme data.
		$theme = wp_get_theme();

		// Return theme version.
		return $theme->get('Version');

	}

	/**
	 * Compare WordPress version
	 *
	 * @access public
	 * @since 1.8.3
	 * @param  string $version - A WordPress version to compare against current version.
	 * @return boolean
	 */
	public static function is_wp_version($version = '5.4')
	{

		global $wp_version;

		// WordPress version.
		return version_compare(strtolower($wp_version), strtolower($version), '>=');

	}


	/**
	 * Check for AMP endpoint
	 *
	 * @return bool
	 * @since 1.8.7
	 */
	public static function oceanwp_is_amp()
	{
		return function_exists('is_amp_endpoint') && is_amp_endpoint();
	}

	/**
	 * Load theme classes
	 *
	 * @since   1.0.0
	 */
	public static function classes()
	{

		// Admin only classes.
		if (is_admin()) {

			// Recommend plugins.
			require_once OCEANWP_INC_DIR . 'activation-notice/class-oceanwp-plugin-manager.php';
			require_once OCEANWP_INC_DIR . 'activation-notice/template.php';

			// Ajax Actions
			if (defined('DOING_AJAX') && DOING_AJAX) {
				require OCEANWP_INC_DIR . 'activation-notice/api.php';
			}

			// Front-end classes.
		}

		// Breadcrumbs class.
		require_once OCEANWP_INC_DIR . 'breadcrumbs.php';

		// Customizer class.
		require_once OCEANWP_INC_DIR . 'customizer/customizer.php';

	}

	/**
	 * Theme Setup
	 *
	 * @since   1.0.0
	 */
	public static function theme_setup()
	{

		// Load text domain.
		load_theme_textdomain('oceanwp', OCEANWP_THEME_DIR . '/languages');

		// Get globals.
		global $content_width;

		// Set content width based on theme's default design.
		if (!isset($content_width)) {
			$content_width = 1200;
		}

		// Register navigation menus.
		register_nav_menus(
			array(
				'topbar_menu' => esc_html__('Top Bar', 'oceanwp'),
				'main_menu' => esc_html__('Main', 'oceanwp'),
				'footer_menu' => esc_html__('Footer', 'oceanwp'),
				'mobile_menu' => esc_html__('Mobile (optional)', 'oceanwp'),
			)
		);

		// Enable support for Post Formats.
		add_theme_support('post-formats', array('video', 'gallery', 'audio', 'quote', 'link'));

		// Enable support for <title> tag.
		add_theme_support('title-tag');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support('post-thumbnails');

		/**
		 * Enable support for header image
		 */
		add_theme_support(
			'custom-header',
			apply_filters(
				'ocean_custom_header_args',
				array(
					'width' => 2000,
					'height' => 1200,
					'flex-height' => true,
					'video' => true,
					'video-active-callback' => '__return_true'
				)
			)
		);

		/**
		 * Enable support for site logo
		 */
		add_theme_support(
			'custom-logo',
			apply_filters(
				'ocean_custom_logo_args',
				array(
					'height' => 45,
					'width' => 164,
					'flex-height' => true,
					'flex-width' => true,
				)
			)
		);

		/*
		 * Switch default core markup for search form, comment form, comments, galleries, captions and widgets
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'widgets',
			)
		);

		// Declare WooCommerce support.
		add_theme_support('woocommerce');
		add_theme_support('wc-product-gallery-zoom');
		add_theme_support('wc-product-gallery-lightbox');
		add_theme_support('wc-product-gallery-slider');

		// Add editor style.
		add_editor_style('assets/css/editor-style.min.css');

		// Declare support for selective refreshing of widgets.
		add_theme_support('customize-selective-refresh-widgets');

	}

	/**
	 * Adds the meta tag to the site header
	 *
	 * @since 1.1.0
	 */
	public static function pingback_header()
	{

		if (is_singular() && pings_open()) {
			printf('<link rel="pingback" href="%s">' . "\n", esc_url(get_bloginfo('pingback_url')));
		}

	}

	/**
	 * Adds the meta tag to the site header
	 *
	 * @since 1.0.0
	 */
	public static function meta_viewport()
	{

		// Meta viewport.
		$viewport = '<meta name="viewport" content="width=device-width, initial-scale=1">';

		// Apply filters for child theme tweaking.
		echo apply_filters('ocean_meta_viewport', $viewport); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}

	/**
	 * Load scripts in the WP admin
	 *
	 * @since 1.0.0
	 */
	public static function admin_scripts()
	{
		global $pagenow;
		if ('nav-menus.php' === $pagenow) {
			wp_enqueue_style('oceanwp-menus', OCEANWP_INC_DIR_URI . 'walker/assets/menus.css', false, OCEANWP_THEME_VERSION);
		}
	}

	/**
	 * Load front-end scripts
	 *
	 * @since   1.0.0
	 */
	public static function theme_css()
	{

		// Define dir.
		$dir = OCEANWP_CSS_DIR_URI;
		$theme_version = OCEANWP_THEME_VERSION;

		// Remove font awesome style from plugins.
		wp_deregister_style('font-awesome');
		wp_deregister_style('fontawesome');

		// Enqueue font awesome style.
		if (get_theme_mod('ocean_performance_fontawesome', 'enabled') === 'enabled') {
			wp_enqueue_style('font-awesome', OCEANWP_THEME_URI . '/assets/fonts/fontawesome/css/all.min.css', false, '6.7.2');
		}

		// Enqueue simple line icons style.
		if (get_theme_mod('ocean_performance_simple_line_icons', 'enabled') === 'enabled') {
			wp_enqueue_style('simple-line-icons', $dir . 'third/simple-line-icons.min.css', false, '2.4.0');
		}

		// Enqueue Main style.
		wp_enqueue_style('oceanwp-style', $dir . 'style.min.css', false, $theme_version);

		// Blog Header styles.
		if (
			'default' !== get_theme_mod('oceanwp_single_post_header_style', 'default')
			&& is_single() && 'post' === get_post_type()
		) {
			wp_enqueue_style('oceanwp-blog-headers', $dir . 'blog/blog-post-headers.css', false, $theme_version);
		}

		// Register perfect-scrollbar plugin style.
		wp_register_style('ow-perfect-scrollbar', $dir . 'third/perfect-scrollbar.css', false, '1.5.0');

		// Register hamburgers buttons to easily use them.
		wp_register_style('oceanwp-hamburgers', $dir . 'third/hamburgers/hamburgers.min.css', false, $theme_version);
		// Register hamburgers buttons styles.
		$hamburgers = oceanwp_hamburgers_styles();
		foreach ($hamburgers as $class => $name) {
			wp_register_style('oceanwp-' . $class . '', $dir . 'third/hamburgers/types/' . $class . '.css', false, $theme_version);
		}

		// Get mobile menu icon style.
		$mobile_menu = get_theme_mod('ocean_mobile_menu_open_hamburger', 'default');
		// Enqueue mobile menu icon style.
		if (!empty($mobile_menu) && 'default' !== $mobile_menu) {
			wp_enqueue_style('oceanwp-hamburgers');
			wp_enqueue_style('oceanwp-' . $mobile_menu . '');
		}

		// If Vertical header style.
		if ('vertical' === oceanwp_header_style()) {
			wp_enqueue_style('oceanwp-hamburgers');
			wp_enqueue_style('oceanwp-spin');
			wp_enqueue_style('ow-perfect-scrollbar');
		}
	}

	/**
	 * Returns all js needed for the front-end
	 *
	 * @since 1.0.0
	 */
	public static function theme_js()
	{

		if (self::oceanwp_is_amp()) {
			return;
		}

		// Get js directory uri.
		$dir = OCEANWP_JS_DIR_URI;

		// Get current theme version.
		$theme_version = OCEANWP_THEME_VERSION;

		// Get localized array.
		$localize_array = self::localize_array();

		// Main script dependencies.
		$main_script_dependencies = array('jquery');

		// Comment reply.
		if (is_singular() && comments_open() && get_option('thread_comments')) {
			wp_enqueue_script('comment-reply');
		}

		// Add images loaded.
		wp_enqueue_script('imagesloaded');

		/**
		 * Load Venors Scripts.
		 */

		// Isotop.
		wp_register_script('ow-isotop', $dir . 'vendors/isotope.pkgd.min.js', array(), '3.0.6', true);

		// Flickity.
		wp_register_script('ow-flickity', $dir . 'vendors/flickity.pkgd.min.js', array(), $theme_version, true);

		// Magnific Popup.
		wp_register_script('ow-magnific-popup', $dir . 'vendors/magnific-popup.min.js', array('jquery'), $theme_version, true);

		// Sidr Mobile Menu.
		wp_register_script('ow-sidr', $dir . 'vendors/sidr.js', array(), $theme_version, true);

		// Perfect Scrollbar.
		wp_register_script('ow-perfect-scrollbar', $dir . 'vendors/perfect-scrollbar.min.js', array(), $theme_version, true);

		// Smooth Scroll.
		wp_register_script('ow-smoothscroll', $dir . 'vendors/smoothscroll.min.js', array(), $theme_version, false);

		/**
		 * Load Theme Scripts.
		 */

		// Theme script.
		wp_enqueue_script('oceanwp-main', $dir . 'theme.min.js', $main_script_dependencies, $theme_version, true);
		wp_localize_script('oceanwp-main', 'oceanwpLocalize', $localize_array);
		array_push($main_script_dependencies, 'oceanwp-main');

		// Blog Masonry script.
		if ('masonry' === oceanwp_blog_grid_style()) {
			array_push($main_script_dependencies, 'ow-isotop');
			wp_enqueue_script('ow-isotop');
			wp_enqueue_script('oceanwp-blog-masonry', $dir . 'blog-masonry.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Menu script.
		switch (oceanwp_header_style()) {
			case 'full_screen':
				wp_enqueue_script('oceanwp-full-screen-menu', $dir . 'full-screen-menu.min.js', $main_script_dependencies, $theme_version, true);
				break;
			case 'vertical':
				array_push($main_script_dependencies, 'ow-perfect-scrollbar');
				wp_enqueue_script('ow-perfect-scrollbar');
				wp_enqueue_script('oceanwp-vertical-header', $dir . 'vertical-header.min.js', $main_script_dependencies, $theme_version, true);
				break;
		}

		// Mobile Menu script.
		switch (oceanwp_mobile_menu_style()) {
			case 'dropdown':
				wp_enqueue_script('oceanwp-drop-down-mobile-menu', $dir . 'drop-down-mobile-menu.min.js', $main_script_dependencies, $theme_version, true);
				break;
			case 'fullscreen':
				wp_enqueue_script('oceanwp-full-screen-mobile-menu', $dir . 'full-screen-mobile-menu.min.js', $main_script_dependencies, $theme_version, true);
				break;
			case 'sidebar':
				array_push($main_script_dependencies, 'ow-sidr');
				wp_enqueue_script('ow-sidr');
				wp_enqueue_script('oceanwp-sidebar-mobile-menu', $dir . 'sidebar-mobile-menu.min.js', $main_script_dependencies, $theme_version, true);
				break;
		}

		// Search script.
		switch (oceanwp_menu_search_style()) {
			case 'drop_down':
				wp_enqueue_script('oceanwp-drop-down-search', $dir . 'drop-down-search.min.js', $main_script_dependencies, $theme_version, true);
				break;
			case 'header_replace':
				wp_enqueue_script('oceanwp-header-replace-search', $dir . 'header-replace-search.min.js', $main_script_dependencies, $theme_version, true);
				break;
			case 'overlay':
				wp_enqueue_script('oceanwp-overlay-search', $dir . 'overlay-search.min.js', $main_script_dependencies, $theme_version, true);
				break;
		}

		// Mobile Search Icon Style.
		if (oceanwp_mobile_menu_search_style() !== 'disabled') {
			wp_enqueue_script('oceanwp-mobile-search-icon', $dir . 'mobile-search-icon.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Equal Height Elements script.
		if (oceanwp_blog_entry_equal_heights()) {
			wp_enqueue_script('oceanwp-equal-height-elements', $dir . 'equal-height-elements.min.js', $main_script_dependencies, $theme_version, true);
		}

		$perf_lightbox = get_theme_mod('ocean_performance_lightbox', 'enabled');

		// Lightbox script.
		if (oceanwp_gallery_is_lightbox_enabled() || $perf_lightbox === 'enabled') {
			array_push($main_script_dependencies, 'ow-magnific-popup');
			wp_enqueue_script('ow-magnific-popup');
			wp_enqueue_script('oceanwp-lightbox', $dir . 'ow-lightbox.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Slider script.
		array_push($main_script_dependencies, 'ow-flickity');
		wp_enqueue_script('ow-flickity');
		wp_enqueue_script('oceanwp-slider', $dir . 'ow-slider.min.js', $main_script_dependencies, $theme_version, true);

		// Scroll Effect script.
		if (get_theme_mod('ocean_performance_scroll_effect', 'enabled') === 'enabled') {
			wp_enqueue_script('oceanwp-scroll-effect', $dir . 'scroll-effect.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Scroll to Top script.
		if (oceanwp_display_scroll_up_button()) {
			wp_enqueue_script('oceanwp-scroll-top', $dir . 'scroll-top.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Custom Select script.
		if (get_theme_mod('ocean_performance_custom_select', 'enabled') === 'enabled') {
			wp_enqueue_script('oceanwp-select', $dir . 'select.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Infinite Scroll script.
		if ('infinite_scroll' === get_theme_mod('ocean_blog_pagination_style', 'standard') || 'infinite_scroll' === get_theme_mod('ocean_woo_pagination_style', 'standard')) {
			wp_enqueue_script('oceanwp-infinite-scroll', $dir . 'ow-infinite-scroll.min.js', $main_script_dependencies, $theme_version, true);
		}

		// Load more pagination script
		if ('load_more' === get_theme_mod('ocean_blog_pagination_style', 'standard') || 'load_more' === get_theme_mod('ocean_woo_pagination_style', 'standard')) {
			wp_enqueue_script('oceanwp-load-more', $dir . 'ow-load-more.min.js', $main_script_dependencies, $theme_version, true);
		}

		// WooCommerce scripts.
		if (
			OCEANWP_WOOCOMMERCE_ACTIVE
			&& 'yes' !== get_theme_mod('ocean_woo_remove_custom_features', 'no')
		) {
			wp_enqueue_script('oceanwp-woocommerce-custom-features', $dir . 'wp-plugins/woocommerce/woo-custom-features.min.js', array('jquery'), $theme_version, true);
			wp_localize_script('oceanwp-woocommerce-custom-features', 'oceanwpLocalize', $localize_array);
		}

		// Register scripts for old addons.
		wp_register_script('nicescroll', $dir . 'vendors/support-old-oceanwp-addons/jquery.nicescroll.min.js', array('jquery'), $theme_version, true);
	}

	/**
	 * Functions.js localize array
	 *
	 * @since 1.0.0
	 */
	public static function localize_array()
	{

		// Create array.
		$sidr_side = get_theme_mod('ocean_mobile_menu_sidr_direction', 'left');
		$sidr_side = $sidr_side ? $sidr_side : 'left';
		$sidr_target = get_theme_mod('ocean_mobile_menu_sidr_dropdown_target', 'link');
		$sidr_target = $sidr_target ? $sidr_target : 'link';
		$vh_target = get_theme_mod('ocean_vertical_header_dropdown_target', 'link');
		$vh_target = $vh_target ? $vh_target : 'link';
		$scroll_offset = get_theme_mod('ocean_scroll_effect_offset_value');
		$scroll_offset = $scroll_offset ? $scroll_offset : 0;
		$array = array(
			'nonce' => wp_create_nonce('oceanwp'),
			'isRTL' => is_rtl(),
			'menuSearchStyle' => oceanwp_menu_search_style(),
			'mobileMenuSearchStyle' => oceanwp_mobile_menu_search_style(),
			'sidrSource' => oceanwp_sidr_menu_source(),
			'sidrDisplace' => get_theme_mod('ocean_mobile_menu_sidr_displace', true) ? true : false,
			'sidrSide' => $sidr_side,
			'sidrDropdownTarget' => $sidr_target,
			'verticalHeaderTarget' => $vh_target,
			'customScrollOffset' => $scroll_offset,
			'customSelects' => '.woocommerce-ordering .orderby, #dropdown_product_cat, .widget_categories select, .widget_archive select, .single-product .variations_form .variations select',
		);

		// WooCart.
		if (OCEANWP_WOOCOMMERCE_ACTIVE) {
			$array['wooCartStyle'] = oceanwp_menu_cart_style();
		}

		// Apply filters and return array.
		return apply_filters('ocean_localize_array', $array);
	}

	/**
	 * Add headers for IE to override IE's Compatibility View Settings
	 *
	 * @param obj $headers   header settings.
	 * @since 1.0.0
	 */
	public static function x_ua_compatible_headers($headers)
	{
		$headers['X-UA-Compatible'] = 'IE=edge';
		return $headers;
	}

	/**
	 * Registers sidebars
	 *
	 * @since   1.0.0
	 */
	public static function register_sidebars()
	{

		$heading = get_theme_mod('ocean_sidebar_widget_heading_tag', 'h4');
		$heading = apply_filters('ocean_sidebar_widget_heading_tag', $heading);

		$foo_heading = get_theme_mod('ocean_footer_widget_heading_tag', 'h4');
		$foo_heading = apply_filters('ocean_footer_widget_heading_tag', $foo_heading);

		// Default Sidebar.
		register_sidebar(
			array(
				'name' => esc_html__('Default Sidebar', 'oceanwp'),
				'id' => 'sidebar',
				'description' => esc_html__('Widgets in this area will be displayed in the left or right sidebar area if you choose the Left or Right Sidebar layout.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="sidebar-box %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $heading . ' class="widget-title">',
				'after_title' => '</' . $heading . '>',
			)
		);

		// Left Sidebar.
		register_sidebar(
			array(
				'name' => esc_html__('Left Sidebar', 'oceanwp'),
				'id' => 'sidebar-2',
				'description' => esc_html__('Widgets in this area are used in the left sidebar region if you use the Both Sidebars layout.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="sidebar-box %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $heading . ' class="widget-title">',
				'after_title' => '</' . $heading . '>',
			)
		);

		// Search Results Sidebar.
		if (get_theme_mod('ocean_search_custom_sidebar', true)) {
			register_sidebar(
				array(
					'name' => esc_html__('Search Results Sidebar', 'oceanwp'),
					'id' => 'search_sidebar',
					'description' => esc_html__('Widgets in this area are used in the search result page.', 'oceanwp'),
					'before_widget' => '<div id="%1$s" class="sidebar-box %2$s clr">',
					'after_widget' => '</div>',
					'before_title' => '<' . $heading . ' class="widget-title">',
					'after_title' => '</' . $heading . '>',
				)
			);
		}

		// Footer 1.
		register_sidebar(
			array(
				'name' => esc_html__('Footer 1', 'oceanwp'),
				'id' => 'footer-one',
				'description' => esc_html__('Widgets in this area are used in the first footer region.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $foo_heading . ' class="widget-title">',
				'after_title' => '</' . $foo_heading . '>',
			)
		);

		// Footer 2.
		register_sidebar(
			array(
				'name' => esc_html__('Footer 2', 'oceanwp'),
				'id' => 'footer-two',
				'description' => esc_html__('Widgets in this area are used in the second footer region.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $foo_heading . ' class="widget-title">',
				'after_title' => '</' . $foo_heading . '>',
			)
		);

		// Footer 3.
		register_sidebar(
			array(
				'name' => esc_html__('Footer 3', 'oceanwp'),
				'id' => 'footer-three',
				'description' => esc_html__('Widgets in this area are used in the third footer region.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $foo_heading . ' class="widget-title">',
				'after_title' => '</' . $foo_heading . '>',
			)
		);

		// Footer 4.
		register_sidebar(
			array(
				'name' => esc_html__('Footer 4', 'oceanwp'),
				'id' => 'footer-four',
				'description' => esc_html__('Widgets in this area are used in the fourth footer region.', 'oceanwp'),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s clr">',
				'after_widget' => '</div>',
				'before_title' => '<' . $foo_heading . ' class="widget-title">',
				'after_title' => '</' . $foo_heading . '>',
			)
		);

	}

	/**
	 * Registers theme_mod strings into Polylang.
	 *
	 * @since 1.1.4
	 */
	public static function polylang_register_string()
	{

		if (function_exists('pll_register_string') && $strings = oceanwp_register_tm_strings()) {
			foreach ($strings as $string => $default) {
				pll_register_string($string, get_theme_mod($string, $default), 'Theme Mod', true);
			}
		}

	}

	/**
	 * All theme functions hook into the oceanwp_head_css filter for this function.
	 *
	 * @param obj $output output value.
	 * @since 1.0.0
	 */
	public static function custom_css($output = null)
	{

		// Add filter for adding custom css via other functions.
		$output = apply_filters('ocean_head_css', $output);

		// If Custom File is selected.
		if ('file' === get_theme_mod('ocean_customzer_styling', 'head')) {

			global $wp_customize;
			$upload_dir = wp_upload_dir();

			// Render CSS in the head.
			if (isset($wp_customize) || !file_exists($upload_dir['basedir'] . '/oceanwp/custom-style.css')) {

				// Minify and output CSS in the wp_head.
				if (!empty($output)) {
					echo "<!-- OceanWP CSS -->\n<style type=\"text/css\">\n" . wp_strip_all_tags(oceanwp_minify_css($output)) . "\n</style>"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
			}
		} else {

			// Minify and output CSS in the wp_head.
			if (!empty($output)) {
				echo "<!-- OceanWP CSS -->\n<style type=\"text/css\">\n" . wp_strip_all_tags(oceanwp_minify_css($output)) . "\n</style>"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

	}

	/**
	 * Minify the WP custom CSS because WordPress doesn't do it by default.
	 *
	 * @param obj $css minify css.
	 * @since 1.1.9
	 */
	public static function minify_custom_css($css)
	{

		return oceanwp_minify_css($css);

	}

	/**
	 * Include Custom CSS file if present.
	 *
	 * @param obj $output output value.
	 * @since 1.4.12
	 */
	public static function custom_style_css($output = null)
	{

		// If Custom File is not selected.
		if ('file' !== get_theme_mod('ocean_customzer_styling', 'head')) {
			return;
		}

		global $wp_customize;
		$upload_dir = wp_upload_dir();

		// Get all the customier css.
		$output = apply_filters('ocean_head_css', $output);

		// Get Custom Panel CSS.
		$output_custom_css = wp_get_custom_css();

		// Minified the Custom CSS.
		$output .= oceanwp_minify_css($output_custom_css);

		// Render CSS from the custom file.
		if (!isset($wp_customize) && file_exists($upload_dir['basedir'] . '/oceanwp/custom-style.css') && !empty($output)) {
			wp_enqueue_style('oceanwp-custom', trailingslashit($upload_dir['baseurl']) . 'oceanwp/custom-style.css', false, false);
		}
	}

	/**
	 * Remove Customizer style script from front-end
	 *
	 * @since 1.4.12
	 */
	public static function remove_customizer_custom_css()
	{

		// If Custom File is not selected.
		if ('file' !== get_theme_mod('ocean_customzer_styling', 'head')) {
			return;
		}

		global $wp_customize;

		// Disable Custom CSS in the frontend head.
		remove_action('wp_head', 'wp_custom_css_cb', 11);
		remove_action('wp_head', 'wp_custom_css_cb', 101);

		// If custom CSS file exists and NOT in customizer screen.
		if (isset($wp_customize)) {
			add_action('wp_footer', 'wp_custom_css_cb', 9999);
		}
	}

	/**
	 * Adds inline CSS for the admin
	 *
	 * @since 1.0.0
	 */
	public static function admin_inline_css()
	{
		echo '<style>div#setting-error-tgmpa{display:block;}</style>';
	}

	/**
	 * Alter the search posts per page
	 *
	 * @param obj $query query.
	 * @since 1.3.7
	 */
	public static function search_posts_per_page($query)
	{
		$posts_per_page = get_theme_mod('ocean_search_post_per_page', '8');
		$posts_per_page = $posts_per_page ? $posts_per_page : '8';

		if ($query->is_main_query() && is_search()) {
			$query->set('posts_per_page', $posts_per_page);
		}
	}

	/**
	 * Alter wp list categories arguments.
	 * Adds a span around the counter for easier styling.
	 *
	 * @param obj $links link.
	 * @since 1.0.0
	 */
	public static function wp_list_categories_args($links)
	{
		$links = str_replace('</a> (', '</a> <span class="cat-count-span">(', $links);
		$links = str_replace(')', ')</span>', $links);
		return $links;
	}

	/**
	 * Alters the default oembed output.
	 * Adds special classes for responsive oembeds via CSS.
	 *
	 * @param obj $cache     cache.
	 * @param url $url       url.
	 * @param obj $attr      attributes.
	 * @param obj $post_ID   post id.
	 * @since 1.0.0
	 */
	public static function add_responsive_wrap_to_oembeds($cache, $url, $attr, $post_ID)
	{

		// Supported video embeds.
		$hosts = apply_filters(
			'ocean_oembed_responsive_hosts',
			array(
				'vimeo.com',
				'youtube.com',
				'youtu.be',
				'blip.tv',
				'money.cnn.com',
				'dailymotion.com',
				'flickr.com',
				'hulu.com',
				'kickstarter.com',
				'vine.co',
				'soundcloud.com',
				'#http://((m|www)\.)?youtube\.com/watch.*#i',
				'#https://((m|www)\.)?youtube\.com/watch.*#i',
				'#http://((m|www)\.)?youtube\.com/playlist.*#i',
				'#https://((m|www)\.)?youtube\.com/playlist.*#i',
				'#http://youtu\.be/.*#i',
				'#https://youtu\.be/.*#i',
				'#https?://(.+\.)?vimeo\.com/.*#i',
				'#https?://(www\.)?dailymotion\.com/.*#i',
				'#https?://dai\.ly/*#i',
				'#https?://(www\.)?hulu\.com/watch/.*#i',
				'#https?://wordpress\.tv/.*#i',
				'#https?://(www\.)?funnyordie\.com/videos/.*#i',
				'#https?://vine\.co/v/.*#i',
				'#https?://(www\.)?collegehumor\.com/video/.*#i',
				'#https?://(www\.|embed\.)?ted\.com/talks/.*#i',
			)
		);

		// Supports responsive.
		$supports_responsive = false;

		// Check if responsive wrap should be added.
		foreach ($hosts as $host) {
			if (strpos($url, $host) !== false) {
				$supports_responsive = true;
				break; // no need to loop further.
			}
		}

		// Output code.
		if ($supports_responsive) {
			return '<p class="responsive-video-wrap clr">' . $cache . '</p>';
		} else {
			return '<div class="oceanwp-oembed-wrap clr">' . $cache . '</div>';
		}

	}

	/**
	 * Adds extra classes to the post_class() output
	 *
	 * @param obj $classes   Return classes.
	 * @since 1.0.0
	 */
	public static function post_class($classes)
	{

		// Get post.
		global $post;

		// Add entry class.
		$classes[] = 'entry';

		// Add has media class.
		if (
			has_post_thumbnail()
			|| get_post_meta($post->ID, 'ocean_post_self_hosted_media', true)
			|| get_post_meta($post->ID, 'ocean_post_oembed', true)
			|| get_post_meta($post->ID, 'ocean_post_video_embed', true)
		) {
			$classes[] = 'has-media';
		}

		// Return classes.
		return $classes;

	}

	/**
	 * Add schema markup to the authors post link
	 *
	 * @param obj $link   Author link.
	 * @since 1.0.0
	 */
	public static function the_author_posts_link($link)
	{

		// Add schema markup.
		$schema = oceanwp_get_schema_markup('author_link');
		if ($schema) {
			$link = str_replace('rel="author"', 'rel="author" ' . $schema, $link);
		}

		// Return link.
		return $link;

	}

	/**
	 * Add support for Elementor Pro locations
	 *
	 * @param obj $elementor_theme_manager    Elementor Instance.
	 * @since 1.5.6
	 */
	public static function register_elementor_locations($elementor_theme_manager)
	{
		$elementor_theme_manager->register_all_core_location();
	}

	/**
	 * Add schema markup to the authors post link
	 *
	 * @since 1.1.5
	 */
	public static function remove_bb_lightbox()
	{
		return true;
	}

}

/**--------------------------------------------------------------------------------
#region Freemius - This logic will only be executed when Ocean Extra is active and has the Freemius SDK
---------------------------------------------------------------------------------*/

if (!function_exists('owp_fs')) {
	if (
		class_exists('Ocean_Extra') &&
		defined('OE_FILE_PATH') &&
		file_exists(dirname(OE_FILE_PATH) . '/includes/freemius/start.php')
	) {
		/**
		 * Create a helper function for easy SDK access.
		 */
		function owp_fs()
		{
			global $owp_fs;

			if (!isset($owp_fs)) {
				// Include Freemius SDK.
				require_once dirname(OE_FILE_PATH) . '/includes/freemius/start.php';

				$owp_fs = fs_dynamic_init(
					array(
						'id' => '3752',
						'bundle_id' => '3767',
						'slug' => 'oceanwp',
						'type' => 'theme',
						'public_key' => 'pk_043077b34f20f5e11334af3c12493',
						'bundle_public_key' => 'pk_c334eb1ae413deac41e30bf00b9dc',
						'is_premium' => false,
						'has_addons' => true,
						'has_paid_plans' => true,
						'menu' => array(
							'slug' => 'oceanwp',
							'account' => true,
							'contact' => false,
							'support' => false,
						),
						'bundle_license_auto_activation' => true,
						'navigation' => 'menu',
						'is_org_compliant' => true,
					)
				);
			}

			return $owp_fs;
		}

		// Init Freemius.
		owp_fs();
		// Signal that SDK was initiated.
		do_action('owp_fs_loaded');
	}
}

// endregion

new OCEANWP_Theme_Class();

/**
 * Register Property Search Map Template
 */
function oceanwp_register_property_search_map_template($templates)
{
	$templates['page-templates/property-search-map.php'] = __('Property Search Map', 'oceanwp');
	return $templates;
}
add_filter('theme_page_templates', 'oceanwp_register_property_search_map_template');

/**
 * Enqueue scripts and styles for property search map
 */
function oceanwp_enqueue_property_search_map_assets()
{
	// Only enqueue on pages using the property search map template
	if (is_page_template('page-templates/property-search-map.php')) {
		// Font Awesome (already included in OceanWP)

		// Leaflet CSS
		wp_enqueue_style(
			'leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			array(),
			'1.9.4'
		);

		// Leaflet JS
		wp_enqueue_script(
			'leaflet',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			array(),
			'1.9.4',
			true
		);

		// Template-specific styles
		wp_enqueue_style(
			'property-search-map',
			OCEANWP_THEME_URI . '/page-templates/property-search-map.css',
			array('leaflet'),
			OCEANWP_THEME_VERSION
		);

		// Template-specific scripts
		wp_enqueue_script(
			'property-search-map',
			OCEANWP_THEME_URI . '/page-templates/property-search-map.js',
			array('jquery', 'leaflet'),
			OCEANWP_THEME_VERSION,
			true
		);

		// Localize script with REST API URL
		wp_localize_script('property-search-map', 'propertySearchMap', array(
			'restUrl' => rest_url('solvista/v1/properties'),
			'nonce' => wp_create_nonce('wp_rest')
		));
	}
}
add_action('wp_enqueue_scripts', 'oceanwp_enqueue_property_search_map_assets');

/**
 * Register Property Custom Post Type
 */
function oceanwp_register_property_post_type()
{
	$labels = array(
		'name' => __('Properties', 'oceanwp'),
		'singular_name' => __('Property', 'oceanwp'),
		'menu_name' => __('Properties', 'oceanwp'),
		'add_new' => __('Add New', 'oceanwp'),
		'add_new_item' => __('Add New Property', 'oceanwp'),
		'edit_item' => __('Edit Property', 'oceanwp'),
		'new_item' => __('New Property', 'oceanwp'),
		'view_item' => __('View Property', 'oceanwp'),
		'search_items' => __('Search Properties', 'oceanwp'),
		'not_found' => __('No properties found', 'oceanwp'),
		'not_found_in_trash' => __('No properties found in Trash', 'oceanwp'),
	);

	$args = array(
		'labels' => $labels,
		'public' => true,
		'has_archive' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'query_var' => true,
		'rewrite' => array('slug' => 'property'),
		'capability_type' => 'post',
		'hierarchical' => false,
		'menu_position' => 5,
		'menu_icon' => 'dashicons-building',
		'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
		'show_in_rest' => true,
	);

	register_post_type('property', $args);

	// Register property meta fields
	register_post_meta('property', 'property_location', array(
		'type' => 'string',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'sanitize_text_field'
	));

	register_post_meta('property', 'property_type', array(
		'type' => 'string',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'sanitize_text_field'
	));

	register_post_meta('property', 'property_price', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'absint'
	));

	register_post_meta('property', 'property_bedrooms', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'absint'
	));

	register_post_meta('property', 'property_bathrooms', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'absint'
	));

	register_post_meta('property', 'property_area', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'absint'
	));

	register_post_meta('property', 'property_latitude', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'floatval'
	));

	register_post_meta('property', 'property_longitude', array(
		'type' => 'number',
		'single' => true,
		'show_in_rest' => true,
		'sanitize_callback' => 'floatval'
	));

	// Register quick filter meta fields
	$quick_filters = array(
		'frontline_beach',
		'frontline_golf',
		'sea_views',
		'gated_community',
		'andalusian_style',
		'renovated'
	);

	foreach ($quick_filters as $filter) {
		register_post_meta('property', 'property_' . $filter, array(
			'type' => 'boolean',
			'single' => true,
			'show_in_rest' => true,
			'sanitize_callback' => 'rest_sanitize_boolean'
		));
	}
}
add_action('init', 'oceanwp_register_property_post_type');

/**
 * Register REST API endpoint for properties
 */
function oceanwp_register_properties_endpoint()
{
	register_rest_route('solvista/v1', '/properties', array(
		'methods' => 'GET',
		'callback' => 'oceanwp_get_properties',
		'permission_callback' => '__return_true'
	));
	
	// Register enhanced properties endpoint for ACF-based properties
	register_rest_route('solvista/v1', '/enhanced-properties', array(
		'methods' => 'GET',
		'callback' => 'oceanwp_get_enhanced_properties',
		'permission_callback' => '__return_true'
	));
	
	// Register unified properties endpoint
	register_rest_route('solvista/v1', '/unified-properties', array(
		'methods' => 'GET',
		'callback' => 'oceanwp_get_unified_properties',
		'permission_callback' => '__return_true'
	));
}
add_action('rest_api_init', 'oceanwp_register_properties_endpoint');

/**
 * Get properties based on filters
 */
function oceanwp_get_properties($request)
{
	// Get parameters from the request
	$params = $request->get_params();

	// Query properties based on parameters
	$args = array(
		'post_type' => 'property',
		'posts_per_page' => -1,
		'meta_query' => array()
	);

	// Add filters based on parameters
	if (!empty($params['location'])) {
		$args['meta_query'][] = array(
			'key' => 'property_location',
			'value' => $params['location']
		);
	}

	if (!empty($params['property_type'])) {
		$args['meta_query'][] = array(
			'key' => 'property_type',
			'value' => $params['property_type']
		);
	}

	if (!empty($params['bedrooms'])) {
		$args['meta_query'][] = array(
			'key' => 'property_bedrooms',
			'value' => $params['bedrooms'],
			'compare' => '>=',
			'type' => 'NUMERIC'
		);
	}

	if (!empty($params['min_price'])) {
		$args['meta_query'][] = array(
			'key' => 'property_price',
			'value' => $params['min_price'],
			'compare' => '>=',
			'type' => 'NUMERIC'
		);
	}

	if (!empty($params['max_price'])) {
		$args['meta_query'][] = array(
			'key' => 'property_price',
			'value' => $params['max_price'],
			'compare' => '<=',
			'type' => 'NUMERIC'
		);
	}

	// Add quick filters
	$quick_filters = array(
		'frontline_beach',
		'frontline_golf',
		'sea_views',
		'gated_community',
		'andalusian_style',
		'renovated'
	);

	foreach ($quick_filters as $filter) {
		if (!empty($params[$filter])) {
			$args['meta_query'][] = array(
				'key' => 'property_' . $filter,
				'value' => '1',
				'compare' => '='
			);
		}
	}

	$query = new WP_Query($args);
	$properties = array();

	if ($query->have_posts()) {
		while ($query->have_posts()) {
			$query->the_post();
			$properties[] = array(
				'id' => get_the_ID(),
				'title' => get_the_title(),
				'url' => get_permalink(),
				'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'),
				'latitude' => get_post_meta(get_the_ID(), 'property_latitude', true),
				'longitude' => get_post_meta(get_the_ID(), 'property_longitude', true),
				'price' => get_post_meta(get_the_ID(), 'property_price', true),
				'bedrooms' => get_post_meta(get_the_ID(), 'property_bedrooms', true),
				'bathrooms' => get_post_meta(get_the_ID(), 'property_bathrooms', true),
				'area' => get_post_meta(get_the_ID(), 'property_area', true)
			);
		}
	}

	wp_reset_postdata();
	return $properties;
}

/**
 * Register REST API endpoint for getting search by map properties
 */

add_action('rest_api_init', function () {
    register_rest_route('resales/v1', '/map-properties', [
        'methods'  => 'GET',
        'callback' => 'get_resales_properties',
        'permission_callback' => '__return_true',
    ]);
});

/**
 * Get reseale properties based for search by map
 */

 function get_resales_properties(WP_REST_Request $request) {
	$requestUrl = build_resales_url($request);

	// Get the limit parameter for zoom-based limiting
	$propertyLimit = $request->get_param('limit');
	$propertyLimit = (!empty($propertyLimit) && $propertyLimit > 0) ? intval($propertyLimit) : null;
	
	// Debug logging
	error_log("Property API Request - Limit: " . ($propertyLimit ?? 'null') . ", URL: " . $requestUrl);

	$urlToCache = substr($requestUrl, -150);
	$cache_key = 'resales_properties_cache_' . sanitize_title($urlToCache);
    
	$cached = get_transient($cache_key);
    if ($cached) {
        return $cached;
    }

    $result = [];
    $ch = curl_init();

	curl_setopt_array($ch, array(
		CURLOPT_URL => $requestUrl,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 120,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
	  ));

    $listResponse = curl_exec($ch);

	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        curl_close($ch);
        return new WP_Error('api_error', 'Unable to fetch property list', ['status' => 500]);
    }

    curl_close($ch);

    $listData = json_decode($listResponse, true);
	
	//pagination - fetch additional pages if needed to reach the requested limit
	$totalProperties = (int) ($listData['QueryInfo']['PropertyCount'] ?? 0);
    $currentPageSize = count($listData['Property'] ?? []);
    $totalPages = ceil($totalProperties / $currentPageSize);

	// Fetch additional pages if:
	// 1. There are more pages available AND
	// 2. Either no limit is set (get all properties) OR we haven't reached the requested limit yet
	$shouldPaginate = $totalPages > 1 && (!$propertyLimit || count($listData['Property'] ?? []) < $propertyLimit);
	
	if($shouldPaginate){
		$previousQueryId = ($listData['QueryInfo']['QueryId']);
		for ($page = 2; $page <= $totalPages; $page++) {
			// Stop fetching if we've reached the requested limit
			if ($propertyLimit && count($listData['Property'] ?? []) >= $propertyLimit) {
				break;
			}
			
			$pageUrl = $requestUrl . "&P_QueryId=" . $previousQueryId . "&p_PageNo=" . $page;
	
			$pageResponse = fetch_curl_json($pageUrl);
			$pageData = json_decode($pageResponse, true);
			$previousQueryId = ($pageData['QueryInfo']['QueryId']);

			if (isset($pageData['Property'])) {
				$listData['Property'] = array_merge($listData['Property'], $pageData['Property']);
			}
		}
	}

	// Apply final limit check to ensure we don't exceed the requested limit
	if ($propertyLimit && isset($listData['Property']) && count($listData['Property']) > $propertyLimit) {
		$listData['Property'] = array_slice($listData['Property'], 0, $propertyLimit);
	}

    if (isset($listData['Property']) && is_array($listData['Property'])) {
        foreach ($listData['Property'] as $item) {
            $reference = $item['Reference'];
            $propertyUrl = "https://webapi.resales-online.com/V6/PropertyDetails?p_agency_filterid=5&p1=1033180&p2=549e6da9b048b768a21e0f82ff3b019566fb164a&P_RefId={$reference}&P_ShowGPSCoords=TRUE";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $propertyUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            $propertyJson = curl_exec($ch);

            if (curl_errno($ch)) {
                curl_close($ch);
                continue;
            }

            curl_close($ch);

            $propertyData = json_decode($propertyJson, true);

            if (isset($propertyData['Property'])) {
                $property = $propertyData['Property'];

				$gpsX = $property['GpsX'] ?? null;
                $gpsY = $property['GpsY'] ?? null;

                if (empty($gpsX) || empty($gpsY)) {
                    $city = $property['Location'] ?? '';
                    $country = $property['Country'] ?? 'Spain';
                    if (!empty($city) && !empty($country)) {
                        $fullLocation = $city . ', ' . $country;
                        $coords = get_city_coordinates($fullLocation);

                        if ($coords) {
                            $gpsX = $coords['latitude'];
                            $gpsY = $coords['longitude'];
                        }
                    }
                }

                $result[] = [
                    'reference' => $property['Reference'] ?? null,
					'propertyUrl' => 'https://solvistaproperty.com/property-details/?P_RefId=' . $property['Reference'] . '&P_ApiId=60826',
                    'gps_x'     => $gpsX,
                    'gps_y'     => $gpsY,
                    'price'     => $property['Price'] ?? null,
                    'province'     => $property['Province'] ?? null,
                    'area'     => $property['Area'] ?? null,
                    'location'     => $property['Location'] ?? null,
                    'country'     => $property['Country'] ?? 'Spain',
                    'beds'     => $property['Bedrooms'] ?? null,
                    'baths'     => $property['Bathrooms'] ?? null,
                    'dimensions'     => $property['Dimensions'] ?? null,
                    'propertySize'     => $property['Built'] ?? null,
                    'description'     => $property['Description'] ?? null,
                    'propertyType'     => $property['PropertyType']['Type'] ?? null,
                    'pictureUrl'     => $property['Pictures']['Picture'][0]['PictureURL'] ?? null,
                ];
            }
        }
    }

	set_transient($cache_key, $result, DAY_IN_SECONDS);

	// Debug logging
	error_log("Property API Response - Requested limit: " . ($propertyLimit ?? 'null') . ", Actual returned: " . count($result));

    return $result;
}

function get_city_coordinates($cityName) {
    $cache_key = 'geo_' . sanitize_title($cityName);
    $cached = get_transient($cache_key);
    if ($cached) {
        return $cached;
    }
	
	$cityEncoded = urlencode($cityName);
    $url = "https://nominatim.openstreetmap.org/search?q={$cityEncoded}&format=json&limit=1";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'MyCityLookupScript/1.0'); // Required by Nominatim API

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === false) {
        return null;
    }

    $data = json_decode($response, true);
    
    if (isset($data[0]['lat']) && isset($data[0]['lon'])) {
        $coordinates = [
            'latitude' => $data[0]['lat'],
            'longitude' => $data[0]['lon'],
        ];

        set_transient($cache_key, $coordinates, YEAR_IN_SECONDS);
        return $coordinates;
    }

    return null;
}

function build_resales_url($request) {
    $location = $request->get_param('Location');
    if (empty($location)) {
        return new WP_Error('missing_location', 'Location parameter is required', ['status' => 400]);
    }

    // Use zoom-based limit for P_PageSize parameter
    $limit = $request->get_param('limit');
    $pageSize = (!empty($limit) && $limit > 0) ? intval($limit) : 40;
    
    // Debug logging
    error_log("Building URL - Requested limit: " . ($limit ?? 'null') . ", Page size: " . $pageSize);

    $baseUrl = "https://webapi.resales-online.com/V6/SearchProperties"
        . "?p_agency_filterid=5"
        . "&p1=1033180"
        . "&p2=549e6da9b048b768a21e0f82ff3b019566fb164a"
        . "&P_PageSize=" . $pageSize;

    $filters = [
        'P_Location'     => $location,
        'P_PropertyTypes' => $request->get_param('PropertyType'),
        'P_Max'         => $request->get_param('PMax'),
        'P_Min'         => $request->get_param('PMin'),
        'P_Built_Max'         => $request->get_param('MaxSize'),
        'P_Built_Min'         => $request->get_param('MinSize'),
        'P_Beds'         => $request->get_param('Beds'),
        'P_Baths'         => $request->get_param('Baths'),
		'P_MustHaveFeatures' => $request->get_param('features'),
		'P_RefId' => $request->get_param('rsoref'),
    ];

    foreach ($filters as $key => $value) {
        if (!empty($value)) {
			sanitizeString($value);

			if($key === 'P_MustHaveFeatures') {
				$parsedValue = parse_filter_feature_parameter($value);
				$baseUrl .= "&{$key}=1&" . $parsedValue;
			}
			else {
				$baseUrl .= "&{$key}=" . urlencode($value);
			}
        }
    }

    return $baseUrl;
}

function parse_filter_feature_parameter($parameter){
	if (strpos($parameter, ',') === false) {
		return $parameter . "=1";
	}
	return str_replace(",", "=1&", $parameter) . "=1";
}

function sanitizeString($str) {
    $str = strip_tags($str);
    $str = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    return trim($str);
}

function fetch_curl_json($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return false;
    }

    curl_close($ch);
    return $response;
}

/**
 * Register REST API endpoint for getting locations
 */

 add_action('rest_api_init', function () {
    register_rest_route('resales/v1', '/get-locations', [
        'methods'  => 'GET',
        'callback' => 'get_locations',
        'permission_callback' => '__return_true',
    ]);
});

/**
 * Get reseale locations
 */

 function get_locations(){
	$curl = curl_init();

	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://webapi.resales-online.com/V6/SearchLocations?p_agency_filterid=5&p1=1033180&p2=549e6da9b048b768a21e0f82ff3b019566fb164a',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 10,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	));

	$response = curl_exec($curl);

	curl_close(handle: $curl);
	return json_decode($response, true);;
 }

 /**
 * Register REST API endpoint for getting property types
 */

 add_action('rest_api_init', function () {
    register_rest_route('resales/v1', '/get-property-types', [
        'methods'  => 'GET',
        'callback' => 'get_property_types',
        'permission_callback' => '__return_true',
    ]);
});

/**
 * Get reseale property types
 */

 function get_property_types(){
	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://webapi.resales-online.com/V6/SearchPropertyTypes?p_agency_filterid=5&p1=1033180&p2=549e6da9b048b768a21e0f82ff3b019566fb164a',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
	  ));

	$response = curl_exec($curl);

	curl_close(handle: $curl);
	return json_decode($response, true);;
 }


 /**
 * Get search features
 */

 add_action('rest_api_init', function () {
    register_rest_route('resales/v1', '/get-search-features', [
        'methods'  => 'GET',
        'callback' => 'get_search_features',
        'permission_callback' => '__return_true',
    ]);
});

/**
 * Get reseale search features
 */

 function get_search_features(){
	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://webapi.resales-online.com/V6/SearchFeatures?p_agency_filterid=5&p1=1033180&p2=549e6da9b048b768a21e0f82ff3b019566fb164a',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
	  ));

	$response = curl_exec($curl);

	curl_close(handle: $curl);
	return json_decode($response, true);;
 }
require_once get_template_directory() . '/inc/acf-bulk-setup.php';

/**
 * Get enhanced properties from ACF fields with full property data structure
 * When no filters provided, returns all properties for caching
 */
function oceanwp_get_enhanced_properties($request)
{
	// Get request parameters
	$params = $request->get_params();
	
	// Check if this is an "all properties" request for caching
	$is_cache_request = empty(array_filter($params, function($value, $key) {
		return !in_array($key, ['per_page', 'page', 'cache_all']) && !empty($value);
	}, ARRAY_FILTER_USE_BOTH));
	
	// Query properties based on parameters
	$args = array(
		'post_type' => 'property',
		'posts_per_page' => $is_cache_request ? -1 : (!empty($params['per_page']) ? intval($params['per_page']) : 40),
		'paged' => $is_cache_request ? 1 : (!empty($params['page']) ? intval($params['page']) : 1),
		'meta_query' => array('relation' => 'AND'),
		'post_status' => 'publish'
	);

	// Only apply filters if not a cache request
	if (!$is_cache_request) {
		// Apply filters based on parameters
		if (!empty($params['Location']) || !empty($params['location'])) {
			$location = !empty($params['Location']) ? $params['Location'] : $params['location'];
			$args['meta_query'][] = array(
				'key' => 'location',
				'value' => $location,
				'compare' => 'LIKE'
			);
		}

		if (!empty($params['PropertyType']) || !empty($params['property_type'])) {
			$property_type = !empty($params['PropertyType']) ? $params['PropertyType'] : $params['property_type'];
			$args['meta_query'][] = array(
				'key' => 'type',
				'value' => $property_type,
				'compare' => 'LIKE'
			);
		}

		if (!empty($params['Beds']) || !empty($params['bedrooms'])) {
			$bedrooms = !empty($params['Beds']) ? $params['Beds'] : $params['bedrooms'];
			$args['meta_query'][] = array(
				'key' => 'beds',
				'value' => intval($bedrooms),
				'compare' => '>=',
				'type' => 'NUMERIC'
			);
		}

		if (!empty($params['PMin']) || !empty($params['min_price'])) {
			$min_price = !empty($params['PMin']) ? $params['PMin'] : $params['min_price'];
			$args['meta_query'][] = array(
				'key' => 'sale_price',
				'value' => intval($min_price),
				'compare' => '>=',
				'type' => 'NUMERIC'
			);
		}

		if (!empty($params['PMax']) || !empty($params['max_price'])) {
			$max_price = !empty($params['PMax']) ? $params['PMax'] : $params['max_price'];
			$args['meta_query'][] = array(
				'key' => 'sale_price',
				'value' => intval($max_price),
				'compare' => '<=',
				'type' => 'NUMERIC'
			);
		}
		
		// Handle reference filter
		if (!empty($params['rsoref']) || !empty($params['reference'])) {
			$reference = !empty($params['rsoref']) ? $params['rsoref'] : $params['reference'];
			
			// Search in post title, content, and custom fields
			$args['meta_query'][] = array(
				'relation' => 'OR',
				array(
					'key' => 'reference',
					'value' => $reference,
					'compare' => 'LIKE'
				),
				array(
					'key' => 'property_reference',
					'value' => $reference,
					'compare' => 'LIKE'
				)
			);
			
			// Also search in post title
			add_filter('posts_where', function($where) use ($reference) {
				global $wpdb;
				$where .= $wpdb->prepare(" OR {$wpdb->posts}.post_title LIKE %s", '%' . $wpdb->esc_like($reference) . '%');
				return $where;
			});
		}

		// Size filters
		if (!empty($params['MinSize']) || !empty($params['min_size'])) {
			$min_size = !empty($params['MinSize']) ? $params['MinSize'] : $params['min_size'];
			$args['meta_query'][] = array(
				'key' => 'built_sqm',
				'value' => intval($min_size),
				'compare' => '>=',
				'type' => 'NUMERIC'
			);
		}

		if (!empty($params['MaxSize']) || !empty($params['max_size'])) {
			$max_size = !empty($params['MaxSize']) ? $params['MaxSize'] : $params['max_size'];
			$args['meta_query'][] = array(
				'key' => 'built_sqm',
				'value' => intval($max_size),
				'compare' => '<=',
				'type' => 'NUMERIC'
			);
		}
	}

	// Execute query
	$query = new WP_Query($args);
	$properties = array();

	if ($query->have_posts()) {
		while ($query->have_posts()) {
			$query->the_post();
			$post_id = get_the_ID();
			
			// Get ACF fields
			$acf_fields = array();
			if (function_exists('get_fields')) {
				$acf_fields = get_fields($post_id) ?: array();
			}
			
			// Build property data structure compatible with the map system
			$property = array(
				'id' => $post_id,
				'title' => get_the_title(),
				'url' => get_permalink(),
				'description' => get_the_excerpt() ?: wp_trim_words(get_the_content(), 25),
				'thumbnail' => get_the_post_thumbnail_url($post_id, 'medium'),
				'images' => array(),
				'source' => 'manual', // Identify as manual property
				
				// Location data
				'location' => $acf_fields['location'] ?? get_post_meta($post_id, 'location', true) ?: '',
				'address' => array(
					'address_1' => $acf_fields['address_1'] ?? get_post_meta($post_id, 'address_1', true) ?: '',
					'address_2' => $acf_fields['address_2'] ?? get_post_meta($post_id, 'address_2', true) ?: '',
					'post_code' => $acf_fields['post_code'] ?? get_post_meta($post_id, 'post_code', true) ?: ''
				),
				'latitude' => floatval($acf_fields['gps_x'] ?? get_post_meta($post_id, 'gps_x', true) ?: 36.5),
				'longitude' => floatval($acf_fields['gps_y'] ?? get_post_meta($post_id, 'gps_y', true) ?: -4.5),
				'gps_x' => floatval($acf_fields['gps_x'] ?? get_post_meta($post_id, 'gps_x', true) ?: 36.5),
				'gps_y' => floatval($acf_fields['gps_y'] ?? get_post_meta($post_id, 'gps_y', true) ?: -4.5),
				
				// Property details
				'type' => $acf_fields['type'] ?? get_post_meta($post_id, 'type', true) ?: '',
				'subtype' => $acf_fields['subtype'] ?? get_post_meta($post_id, 'subtype', true) ?: '',
				'bedrooms' => intval($acf_fields['beds'] ?? get_post_meta($post_id, 'beds', true) ?: 0),
				'bathrooms' => intval($acf_fields['baths'] ?? get_post_meta($post_id, 'baths', true) ?: 0),
				'beds' => intval($acf_fields['beds'] ?? get_post_meta($post_id, 'beds', true) ?: 0),
				'baths' => intval($acf_fields['baths'] ?? get_post_meta($post_id, 'baths', true) ?: 0),
				'propertySize' => intval($acf_fields['built_sqm'] ?? get_post_meta($post_id, 'built_sqm', true) ?: 0),
				'built' => intval($acf_fields['built_sqm'] ?? get_post_meta($post_id, 'built_sqm', true) ?: 0),
				'terrace' => intval($acf_fields['terrace_sqm'] ?? get_post_meta($post_id, 'terrace_sqm', true) ?: 0),
				'garden_plot' => intval($acf_fields['garden_plot_sqm'] ?? get_post_meta($post_id, 'garden_plot_sqm', true) ?: 0),
				'floor' => intval($acf_fields['floor'] ?? get_post_meta($post_id, 'floor', true) ?: 0),
				'levels' => intval($acf_fields['levels'] ?? get_post_meta($post_id, 'levels', true) ?: 0),
				'year' => $acf_fields['completion_year'] ?? get_post_meta($post_id, 'completion_year', true) ?: '',
				'completed' => $acf_fields['completed'] ?? get_post_meta($post_id, 'completed', true) ?: '',
				
				// Pricing
				'price' => intval($acf_fields['sale_price'] ?? get_post_meta($post_id, 'sale_price', true) ?: 0),
				'sale_price' => intval($acf_fields['sale_price'] ?? get_post_meta($post_id, 'sale_price', true) ?: 0),
				'currency' => 'EUR',
				'for_sale' => $acf_fields['for_sale'] ?? get_post_meta($post_id, 'for_sale', true) ?: false,
				'commission' => intval($acf_fields['commission'] ?? get_post_meta($post_id, 'commission', true) ?: 0),
				'community_fees' => intval($acf_fields['community_fees'] ?? get_post_meta($post_id, 'community_fees', true) ?: 0),
				'ibi_fees' => intval($acf_fields['ibi_fees'] ?? get_post_meta($post_id, 'ibi_fees', true) ?: 0),
				
				// Property reference
				'reference' => $acf_fields['reference'] ?? get_post_meta($post_id, 'reference', true) ?: ('MAN-' . $post_id),
				'property_reference' => $acf_fields['property_reference'] ?? get_post_meta($post_id, 'property_reference', true) ?: ('MAN-' . $post_id),
				
				// Features
				'quick_features' => $acf_fields['quick_features'] ?? get_post_meta($post_id, 'quick_features', true) ?: array(),
				'features' => array(),
				
				// Descriptions
				'descriptions' => array(
					'en' => $acf_fields['description_en'] ?? get_post_meta($post_id, 'description_en', true) ?: '',
					'es' => $acf_fields['description_es'] ?? get_post_meta($post_id, 'description_es', true) ?: '',
					'pl' => $acf_fields['description_pl'] ?? get_post_meta($post_id, 'description_pl', true) ?: ''
				),
				
				// Media
				'virtual_tour' => $acf_fields['virtual_tour_url'] ?? get_post_meta($post_id, 'virtual_tour_url', true) ?: '',
				'video_tour' => $acf_fields['video_tour_url'] ?? get_post_meta($post_id, 'video_tour_url', true) ?: '',
				'pictureUrl' => get_the_post_thumbnail_url($post_id, 'medium') ?: '',
				'propertyUrl' => get_permalink($post_id),
				
				// Contact info
				'contacts' => array(
					'owner' => $acf_fields['owner_1'] ?? get_post_meta($post_id, 'owner_1', true) ?: '',
					'key_status' => $acf_fields['key_status'] ?? get_post_meta($post_id, 'key_status', true) ?: '',
					'key_id' => $acf_fields['key_id'] ?? get_post_meta($post_id, 'key_id', true) ?: ''
				),
				
				// Additional data for map display
				'dateAdded' => get_the_date('Y-m-d', $post_id),
				'province' => $acf_fields['location'] ?? get_post_meta($post_id, 'location', true) ?: 'Málaga',
				'country' => 'Spain',
				'propertyType' => $acf_fields['type'] ?? get_post_meta($post_id, 'type', true) ?: 'Property',
				'area' => intval($acf_fields['built_sqm'] ?? get_post_meta($post_id, 'built_sqm', true) ?: 0),
				'dimensions' => $acf_fields['dimensions'] ?? get_post_meta($post_id, 'dimensions', true) ?: ''
			);
			
			// Process gallery images if ACF is available
			if (function_exists('get_field') && !empty($acf_fields['property_gallery'])) {
				foreach ($acf_fields['property_gallery'] as $image) {
					if (is_array($image)) {
						$property['images'][] = array(
							'url' => $image['sizes']['medium'] ?? $image['url'],
							'fullUrl' => $image['url'],
							'caption' => $image['caption'] ?? ''
						);
					}
				}
			}
			
			// Set thumbnail from gallery if not set
			if (empty($property['thumbnail']) && !empty($property['images'])) {
				$property['thumbnail'] = $property['images'][0]['url'];
				$property['pictureUrl'] = $property['images'][0]['url'];
			}
			
			// Process flexible content features if ACF Pro is available
			if (function_exists('get_field') && !empty($acf_fields['property_features'])) {
				foreach ($acf_fields['property_features'] as $feature_group) {
					if (!is_array($feature_group)) continue;
					
					$layout = $feature_group['acf_fc_layout'] ?? '';
					
					switch ($layout) {
						case 'location_setting':
							if (!empty($feature_group['location_features'])) {
								$property['features'] = array_merge($property['features'], $feature_group['location_features']);
							}
							break;
						case 'property_views':
							if (!empty($feature_group['views'])) {
								$property['features'] = array_merge($property['features'], array_map(function($view) {
									return $view . '_view';
								}, $feature_group['views']));
							}
							break;
						case 'pool_outdoor':
							if (!empty($feature_group['pool_type'])) {
								$property['features'] = array_merge($property['features'], $feature_group['pool_type']);
							}
							if (!empty($feature_group['garden_features'])) {
								$property['features'] = array_merge($property['features'], $feature_group['garden_features']);
							}
							break;
						case 'security_parking':
							if (!empty($feature_group['security_features'])) {
								$property['features'] = array_merge($property['features'], $feature_group['security_features']);
							}
							if (!empty($feature_group['parking_features'])) {
								$property['features'] = array_merge($property['features'], $feature_group['parking_features']);
							}
							break;
					}
				}
			}
			
			$properties[] = $property;
		}
	}
	
	wp_reset_postdata();
	
	// Remove the posts_where filter if it was added for reference search
	remove_all_filters('posts_where');
	
	// Return response with pagination info and cache indicator
	return array(
		'properties' => $properties,
		'pagination' => array(
			'total' => $query->found_posts,
			'pages' => $query->max_num_pages,
			'current_page' => $query->get('paged') ?: 1,
			'per_page' => $query->get('posts_per_page')
		),
		'source' => 'manual',
		'is_cache_response' => $is_cache_request
	);
}

/**
 * Get unified properties from both API and manual sources
 */
function oceanwp_get_unified_properties($request)
{
	$params = $request->get_params();
	$all_properties = array();
	
	// Get manual properties (ACF)
	$manual_response = oceanwp_get_enhanced_properties($request);
	$manual_properties = $manual_response['properties'] ?? array();
	
	// Get API properties if the function exists
	if (function_exists('get_resales_properties')) {
		try {
			$api_response = get_resales_properties($request);
			$api_properties = array();
			
			if (is_array($api_response)) {
				$api_properties = $api_response;
				
				// Mark API properties with source
				foreach ($api_properties as &$property) {
					$property['source'] = 'api';
					if (empty($property['reference'])) {
						$property['reference'] = 'API-' . ($property['id'] ?? uniqid());
					}
				}
			}
			
			$all_properties = array_merge($manual_properties, $api_properties);
		} catch (Exception $e) {
			$all_properties = $manual_properties;
		}
	} else {
		$all_properties = $manual_properties;
	}
	
	// Apply unified sorting if requested
	if (!empty($params['sort_order']) && count($all_properties) > 0) {
		usort($all_properties, function($a, $b) use ($params) {
			switch ($params['sort_order']) {
				case 'price-asc':
					return intval($a['price'] ?? 0) - intval($b['price'] ?? 0);
				case 'price-desc':
					return intval($b['price'] ?? 0) - intval($a['price'] ?? 0);
				case 'size-asc':
					return intval($a['propertySize'] ?? 0) - intval($b['propertySize'] ?? 0);
				case 'size-desc':
					return intval($b['propertySize'] ?? 0) - intval($a['propertySize'] ?? 0);
				case 'newest':
					return strtotime($b['dateAdded'] ?? '1970-01-01') - strtotime($a['dateAdded'] ?? '1970-01-01');
				default:
					return 0;
			}
		});
	}
	
	// Apply pagination to combined results
	$per_page = !empty($params['per_page']) ? intval($params['per_page']) : 40;
	$page = !empty($params['page']) ? intval($params['page']) : 1;
	$offset = ($page - 1) * $per_page;
	
	$total_properties = count($all_properties);
	$paged_properties = array_slice($all_properties, $offset, $per_page);
	
	return array(
		'properties' => $paged_properties,
		'pagination' => array(
			'total' => $total_properties,
			'pages' => ceil($total_properties / $per_page),
			'current_page' => $page,
			'per_page' => $per_page
		),
		'sources' => array(
			'manual_count' => count($manual_properties),
			'api_count' => count($all_properties) - count($manual_properties)
		)
	);
}

/**
 * AJAX handler for property contact form
 */
function handle_property_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'property_contact_nonce')) {
        wp_die(json_encode(['success' => false, 'data' => 'Security check failed']));
    }
    
    // Get form data
    $property_id = intval($_POST['property_id']);
    $property_reference = sanitize_text_field($_POST['property_reference']);
    $property_title = sanitize_text_field($_POST['property_title']);
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email)) {
        wp_die(json_encode(['success' => false, 'data' => 'Please fill in all required fields']));
    }
    
    // Validate email
    if (!is_email($email)) {
        wp_die(json_encode(['success' => false, 'data' => 'Please enter a valid email address']));
    }
    
    // Prepare email content
    $subject = 'Property Enquiry: ' . $property_reference;
    $email_content = "
    New property enquiry received:
    
    Property: {$property_title} ({$property_reference})
    Name: {$first_name} {$last_name}
    Email: {$email}
    Phone: {$phone}
    Message: {$message}
    
    ---
    This enquiry was sent from the property details page.
    ";
    
    // Send email
    $admin_email = get_option('admin_email', 'info@solvistaproperty.com');
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    
    $sent = wp_mail($admin_email, $subject, $email_content, $headers);
    
    if ($sent) {
        // Store enquiry in database (optional)
        $enquiry_data = array(
            'property_id' => $property_id,
            'property_reference' => $property_reference,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'date' => current_time('mysql')
        );
        
        // You can store this in a custom table or as post meta
        update_post_meta($property_id, '_enquiry_' . time(), $enquiry_data);
        
        wp_die(json_encode(['success' => true, 'data' => 'Message sent successfully!']));
    } else {
        wp_die(json_encode(['success' => false, 'data' => 'Failed to send message. Please try again.']));
    }
}

add_action('wp_ajax_property_contact_form', 'handle_property_contact_form');
add_action('wp_ajax_nopriv_property_contact_form', 'handle_property_contact_form');
