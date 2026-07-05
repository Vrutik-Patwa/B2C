<?php
/**
 * AJAX handlers
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_aevana_toggle_wishlist', 'aevana_ajax_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_aevana_toggle_wishlist', 'aevana_ajax_toggle_wishlist' );

/**
 * Toggle wishlist AJAX.
 */
function aevana_ajax_toggle_wishlist() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => __( 'Invalid product.', 'aevana' ) ) );
	}
	$added = aevana_toggle_wishlist( $product_id );
	wp_send_json_success( array(
		'added'  => $added,
		'count'  => aevana_wishlist_count(),
		'message'=> $added ? __( 'Added to wishlist ♡', 'aevana' ) : __( 'Removed from wishlist', 'aevana' ),
	) );
}

add_action( 'wp_ajax_aevana_add_to_cart', 'aevana_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_aevana_add_to_cart', 'aevana_ajax_add_to_cart' );

/**
 * Add to cart AJAX.
 */
function aevana_ajax_add_to_cart() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity   = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;
	$variation  = isset( $_POST['variation'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['variation'] ) ) : array();

	if ( ! $product_id || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => __( 'Unable to add to cart.', 'aevana' ) ) );
	}

	$cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity, 0, array(), $variation );
	if ( ! $cart_item_key ) {
		wp_send_json_error( array( 'message' => __( 'Please select product options.', 'aevana' ) ) );
	}

	wp_send_json_success( array(
		'message'   => __( 'Added to bag ✓', 'aevana' ),
		'cart_count'=> WC()->cart->get_cart_contents_count(),
		'cart_hash' => WC()->cart->get_cart_hash(),
	) );
}

add_action( 'wp_ajax_aevana_filter_products', 'aevana_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_aevana_filter_products', 'aevana_ajax_filter_products' );

/**
 * Filter products AJAX.
 */
function aevana_ajax_filter_products() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );

	$page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
	$per_page = (int) aevana_get_option( 'products_per_page', 20 );
	$orderby  = isset( $_POST['orderby'] ) ? sanitize_text_field( wp_unslash( $_POST['orderby'] ) ) : 'date';

	$args = array(
		'limit'   => $per_page,
		'page'    => $page,
		'status'  => 'publish',
		'return'  => 'ids',
		'orderby' => 'date',
		'order'   => 'DESC',
	);

	switch ( $orderby ) {
		case 'price':
			$args['orderby'] = 'price';
			$args['order']   = 'ASC';
			break;
		case 'price-desc':
			$args['orderby'] = 'price';
			$args['order']   = 'DESC';
			break;
		case 'popularity':
			$args['orderby'] = 'popularity';
			break;
		case 'rating':
			$args['orderby'] = 'rating';
			break;
	}

	if ( ! empty( $_POST['min_price'] ) ) {
		$args['min_price'] = floatval( $_POST['min_price'] );
	}
	if ( ! empty( $_POST['max_price'] ) ) {
		$args['max_price'] = floatval( $_POST['max_price'] );
	}
	if ( ! empty( $_POST['categories'] ) ) {
		$args['category'] = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['categories'] ) );
	}
	if ( ! empty( $_POST['in_stock'] ) ) {
		$args['stock_status'] = 'instock';
	}

	$product_ids = wc_get_products( $args );
	$total       = wc_get_products( array_merge( $args, array( 'limit' => -1, 'return' => 'ids', 'page' => 1 ) ) );
	$total_count = is_array( $total ) ? count( $total ) : 0;

	ob_start();
	if ( ! empty( $product_ids ) ) {
		foreach ( $product_ids as $pid ) {
			$GLOBALS['product'] = wc_get_product( $pid );
			get_template_part( 'template-parts/product', 'card' );
		}
	}
	$html = ob_get_clean();

	wp_send_json_success( array(
		'html'       => $html,
		'has_more'   => ( $page * $per_page ) < $total_count,
		'total'      => $total_count,
		'page'       => $page,
	) );
}

add_action( 'wp_ajax_aevana_newsletter', 'aevana_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_aevana_newsletter', 'aevana_ajax_newsletter' );

/**
 * Newsletter signup AJAX.
 */
function aevana_ajax_newsletter() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address', 'aevana' ) ) );
	}
	do_action( 'aevana_newsletter_signup', $email );
	wp_send_json_success( array( 'message' => __( 'Welcome! Check your email for offers.', 'aevana' ) ) );
}

add_action( 'wp_ajax_aevana_search', 'aevana_ajax_search' );
add_action( 'wp_ajax_nopriv_aevana_search', 'aevana_ajax_search' );

/**
 * Product search AJAX.
 */
function aevana_ajax_search() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );
	$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';
	if ( strlen( $query ) < 2 ) {
		wp_send_json_success( array( 'results' => array() ) );
	}

	$products = wc_get_products( array(
		'limit'  => 8,
		's'      => $query,
		'status' => 'publish',
	) );

	$results = array();
	foreach ( $products as $product ) {
		$results[] = array(
			'id'    => $product->get_id(),
			'name'  => $product->get_name(),
			'url'   => $product->get_permalink(),
			'price' => strip_tags( wc_price( $product->get_price() ) ),
			'image' => wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ),
		);
	}

	wp_send_json_success( array( 'results' => $results ) );
}

add_action( 'wp_ajax_aevana_submit_payment_proof', 'aevana_ajax_payment_proof' );
add_action( 'wp_ajax_nopriv_aevana_submit_payment_proof', 'aevana_ajax_payment_proof' );

/**
 * Submit UPI payment proof.
 */
function aevana_ajax_payment_proof() {
	check_ajax_referer( 'aevana_nonce', 'nonce' );
	$order_id = isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0;
	$utr      = isset( $_POST['utr'] ) ? sanitize_text_field( wp_unslash( $_POST['utr'] ) ) : '';

	if ( ! $order_id ) {
		wp_send_json_error( array( 'message' => __( 'Invalid order.', 'aevana' ) ) );
	}

	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		wp_send_json_error( array( 'message' => __( 'Order not found.', 'aevana' ) ) );
	}

	if ( $utr ) {
		$order->update_meta_data( '_aevana_payment_utr', $utr );
	}

	if ( ! empty( $_FILES['proof'] ) && ! empty( $_FILES['proof']['tmp_name'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attachment_id = media_handle_upload( 'proof', $order_id );
		if ( ! is_wp_error( $attachment_id ) ) {
			$order->update_meta_data( '_aevana_payment_proof', $attachment_id );
		}
	}

	$order->update_status( 'on-hold', __( 'Payment proof submitted — awaiting verification.', 'aevana' ) );
	$order->save();

	wp_send_json_success( array(
		'message'      => __( 'Payment confirmed!', 'aevana' ),
		'redirect_url' => add_query_arg( 'order', $order_id, home_url( '/checkout/confirmation/' ) ),
	) );
}
