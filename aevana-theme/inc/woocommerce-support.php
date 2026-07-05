<?php
/**
 * WooCommerce support and customizations
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action( 'woocommerce_before_main_content', 'aevana_wc_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'aevana_wc_wrapper_end', 10 );

/**
 * WooCommerce wrapper start.
 */
function aevana_wc_wrapper_start() {
	echo '<main id="main-content" class="ae-main ae-woocommerce">';
}

/**
 * WooCommerce wrapper end.
 */
function aevana_wc_wrapper_end() {
	echo '</main>';
}

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_filter( 'loop_shop_columns', 'aevana_loop_columns' );
add_filter( 'loop_shop_per_page', 'aevana_products_per_page' );

/**
 * Shop columns.
 *
 * @return int
 */
function aevana_loop_columns() {
	return 4;
}

/**
 * Products per page.
 *
 * @return int
 */
function aevana_products_per_page() {
	return (int) aevana_get_option( 'products_per_page', 20 );
}

add_filter( 'woocommerce_add_to_cart_fragments', 'aevana_cart_fragments' );

/**
 * Cart count fragment.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function aevana_cart_fragments( $fragments ) {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	ob_start();
	?>
	<span class="ae-header__cart-count<?php echo $count ? '' : ' is-hidden'; ?>" data-cart-count><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['.ae-header__cart-count'] = ob_get_clean();
	return $fragments;
}

/**
 * Get new arrival products.
 *
 * @param int $limit Limit.
 * @return array
 */
function aevana_get_new_arrivals( $limit = 8 ) {
	return wc_get_products( array(
		'limit'   => $limit,
		'orderby' => 'date',
		'order'   => 'DESC',
		'status'  => 'publish',
	) );
}

/**
 * Get best seller products.
 *
 * @param int $limit Limit.
 * @return array
 */
function aevana_get_best_sellers( $limit = 8 ) {
	return wc_get_products( array(
		'limit'   => $limit,
		'orderby' => 'popularity',
		'order'   => 'DESC',
		'status'  => 'publish',
	) );
}

/**
 * Get shop categories for homepage.
 *
 * @param int $count Count.
 * @return array
 */
function aevana_get_featured_categories( $count = 3 ) {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => $count,
		'orderby'    => 'count',
		'order'      => 'DESC',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

add_action( 'woocommerce_before_shop_loop', 'aevana_shop_header', 5 );

/**
 * Shop page header with breadcrumb.
 */
function aevana_shop_header() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}
	aevana_breadcrumb();
	?>
	<div class="ae-shop-header ae-container">
		<h1 class="ae-shop-header__title">
			<?php
			if ( is_product_category() ) {
				single_term_title();
			} else {
				esc_html_e( 'Shop All', 'aevana' );
			}
			?>
		</h1>
	</div>
	<?php
}

add_action( 'init', 'aevana_register_wishlist_endpoint' );

/**
 * Register wishlist endpoint.
 */
function aevana_register_wishlist_endpoint() {
	add_rewrite_rule( '^wishlist/?$', 'index.php?aevana_wishlist=1', 'top' );
	add_rewrite_tag( '%aevana_wishlist%', '1' );
}

add_filter( 'query_vars', 'aevana_wishlist_query_var' );

/**
 * Add wishlist query var.
 *
 * @param array $vars Vars.
 * @return array
 */
function aevana_wishlist_query_var( $vars ) {
	$vars[] = 'aevana_wishlist';
	return $vars;
}

add_action( 'template_redirect', 'aevana_wishlist_template' );

/**
 * Load wishlist template.
 */
function aevana_wishlist_template() {
	if ( get_query_var( 'aevana_wishlist' ) ) {
		include AEVANA_DIR . '/page-templates/wishlist.php';
		exit;
	}
}

add_action( 'woocommerce_product_query', 'aevana_filter_shop_query' );

/**
 * Apply URL filter params to shop query.
 *
 * @param WP_Query $q Query.
 */
function aevana_filter_shop_query( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}

	if ( isset( $_GET['filter'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$filter = sanitize_text_field( wp_unslash( $_GET['filter'] ) ); // phpcs:ignore
		if ( 'new-arrivals' === $filter ) {
			$q->set( 'orderby', 'date' );
			$q->set( 'order', 'DESC' );
		} elseif ( 'best-sellers' === $filter || 'trending' === $filter ) {
			$q->set( 'meta_key', 'total_sales' );
			$q->set( 'orderby', 'meta_value_num' );
			$q->set( 'order', 'DESC' );
		}
	}
}

add_filter( 'woocommerce_product_single_add_to_cart_text', 'aevana_add_to_cart_text' );

/**
 * Custom add to cart text.
 *
 * @return string
 */
function aevana_add_to_cart_text() {
	return __( 'Add to Bag', 'aevana' );
}

add_filter( 'woocommerce_product_add_to_cart_text', 'aevana_add_to_cart_text' );
