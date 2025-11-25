<?php
/**
 * aphe functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package aphe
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
function aphe_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on aphe, use a find and replace
		* to change 'aphe' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'aphe', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'aphe' ),
            'menu-left' => esc_html__( 'Header Left', 'aphe' ),
            'menu-right' => esc_html__( 'Header Right', 'aphe' ),
            'footer-shop' => esc_html__( 'Footer Shop', 'aphe' ),
            'footer-care' => esc_html__( 'Footer Care', 'aphe' ),
            'footer-legal' => esc_html__( 'Footer Legal', 'aphe' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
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
			'aphe_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

    // Add WooCommerce Support
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'aphe_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function aphe_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'aphe_content_width', 640 );
}
add_action( 'after_setup_theme', 'aphe_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function aphe_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'aphe' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'aphe' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'aphe_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function aphe_enqueue_scripts() {
	// 1. Global Design Tokens (Root CSS)
	wp_enqueue_style( 'aphe-root', get_template_directory_uri() . '/assets/css/root.css', array(), _S_VERSION );
    
    // 2. App Utilities & Styles
    wp_enqueue_style( 'aphe-app', get_template_directory_uri() . '/assets/css/app.css', array('aphe-root'), _S_VERSION );

	// 3. Main Stylesheet
	wp_enqueue_style( 'aphe-style', get_stylesheet_uri(), array('aphe-app'), _S_VERSION );
	wp_style_add_data( 'aphe-style', 'rtl', 'replace' );

	// 3. External Libraries (CDN)
	// Icons: Phosphor (Light/Thin for romantic vibe)
	wp_enqueue_script( 'aphe-icons', 'https://unpkg.com/@phosphor-icons/web', array(), null, false );
	
	// GSAP & ScrollTrigger
	wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true );
	wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), '3.12.2', true );
	
	// Lenis (Smooth Scroll)
	wp_enqueue_script( 'lenis', 'https://cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.29/bundled/lenis.min.js', array(), '1.0.29', true );
	
	// Swiper (Carousel)
	wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0' );
	wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true );

	// 4. Theme Logic
	wp_enqueue_script( 'aphe-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
    // wp_enqueue_script( 'aphe-cursor', get_template_directory_uri() . '/assets/js/logic-cursor.js', array(), _S_VERSION, true );
    wp_enqueue_script( 'aphe-scroll', get_template_directory_uri() . '/assets/js/logic-scroll.js', array('lenis'), _S_VERSION, true );
    wp_enqueue_script( 'aphe-ajax', get_template_directory_uri() . '/assets/js/logic-ajax.js', array('jquery', 'wc-add-to-cart'), _S_VERSION, true );
    wp_enqueue_script( 'aphe-carousel', get_template_directory_uri() . '/assets/js/logic-carousel.js', array('swiper-js'), _S_VERSION, true );
    wp_enqueue_script( 'aphe-editorial', get_template_directory_uri() . '/assets/js/logic-editorial.js', array(), _S_VERSION, true );
    wp_enqueue_script( 'aphe-ui', get_template_directory_uri() . '/assets/js/logic-ui.js', array(), _S_VERSION, true );
    wp_enqueue_script( 'aphe-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
    // Enqueue Google Fonts (Cormorant Garamond & Montserrat)
    wp_enqueue_style( 'aphe-google-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500;1,600&family=Montserrat:wght@200;300;400;500&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'aphe_enqueue_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';


/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Custom Fields.
 */
require get_template_directory() . '/inc/custom-fields.php';

/**
 * Custom Post Types.
 */
require get_template_directory() . '/inc/post-types.php';

/**
 * WooCommerce Hooks.
 */
require get_template_directory() . '/inc/woocommerce-hooks.php';

