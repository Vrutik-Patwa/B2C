<?php
/**
 * Theme setup
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'aevana_setup' );

/**
 * Theme setup hook.
 */
function aevana_setup() {
	load_theme_textdomain( 'aevana', AEVANA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary'   => __( 'Primary Menu', 'aevana' ),
		'footer-1'  => __( 'Footer Customer Service', 'aevana' ),
		'footer-2'  => __( 'Footer Company', 'aevana' ),
	) );

	add_image_size( 'aevana-product', 600, 800, true );
	add_image_size( 'aevana-hero', 1920, 1080, true );
	add_image_size( 'aevana-category', 640, 480, true );
}

add_action( 'wp_enqueue_scripts', 'aevana_enqueue_assets' );

/**
 * Enqueue styles and scripts.
 */
function aevana_enqueue_assets() {
	wp_enqueue_style(
		'aevana-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'aevana-style', AEVANA_URI . '/assets/css/style.css', array(), AEVANA_VERSION );
	wp_enqueue_style( 'aevana-responsive', AEVANA_URI . '/assets/css/responsive.css', array( 'aevana-style' ), AEVANA_VERSION );

	wp_enqueue_script(
		'swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11.0.0',
		true
	);
	wp_enqueue_style(
		'swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11.0.0'
	);

	wp_enqueue_script( 'aevana-main', AEVANA_URI . '/assets/js/main.js', array(), AEVANA_VERSION, true );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'aevana-cart', AEVANA_URI . '/assets/js/cart.js', array( 'aevana-main' ), AEVANA_VERSION, true );
		wp_enqueue_script( 'aevana-wishlist', AEVANA_URI . '/assets/js/wishlist.js', array( 'aevana-main' ), AEVANA_VERSION, true );

		if ( is_shop() || is_product_taxonomy() ) {
			wp_enqueue_script( 'aevana-filters', AEVANA_URI . '/assets/js/filters.js', array( 'aevana-main' ), AEVANA_VERSION, true );
			wp_enqueue_script( 'aevana-infinite-scroll', AEVANA_URI . '/assets/js/infinite-scroll.js', array( 'aevana-main' ), AEVANA_VERSION, true );
		}
	}

	wp_localize_script( 'aevana-main', 'aevanaData', array(
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'nonce'         => wp_create_nonce( 'aevana_nonce' ),
		'cartUrl'       => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'checkoutUrl'   => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
		'accountUrl'    => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '',
		'shopUrl'       => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		'wishlistUrl'   => home_url( '/wishlist/' ),
		'alertInterval' => (int) aevana_get_option( 'alert_bar_interval', 5 ),
		'heroInterval'  => (int) aevana_get_option( 'hero_banner_interval', 5 ),
		'i18n'          => array(
			'addedToBag'    => __( 'Added to bag ✓', 'aevana' ),
			'addedWishlist' => __( 'Added to wishlist ♡', 'aevana' ),
			'removedWishlist' => __( 'Removed from wishlist', 'aevana' ),
			'invalidEmail'  => __( 'Please enter a valid email address', 'aevana' ),
			'subscribing'   => __( 'Subscribing...', 'aevana' ),
			'welcomeNewsletter' => __( 'Welcome! Check your email for offers.', 'aevana' ),
			'loadingMore'   => __( 'Loading more products...', 'aevana' ),
			'noMoreProducts'=> __( 'No more products', 'aevana' ),
			'noProducts'    => __( 'No products found. Try adjusting your filters.', 'aevana' ),
			'copied'        => __( 'Copied ✓', 'aevana' ),
		),
	) );
}

add_action( 'widgets_init', 'aevana_widgets_init' );
add_action( 'after_switch_theme', 'aevana_flush_rewrites' );

/**
 * Register widget areas.
 */
function aevana_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Shop Sidebar', 'aevana' ),
		'id'            => 'shop-sidebar',
		'before_widget' => '<div class="ae-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="ae-widget__title">',
		'after_title'   => '</h3>',
	) );
}

/**
 * Flush rewrite rules on theme activation.
 */
function aevana_flush_rewrites() {
	if ( function_exists( 'aevana_register_wishlist_endpoint' ) ) {
		aevana_register_wishlist_endpoint();
	}
	flush_rewrite_rules();
}
