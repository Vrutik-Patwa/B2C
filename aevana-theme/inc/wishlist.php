<?php
/**
 * Wishlist functionality
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get wishlist product IDs.
 *
 * @return array
 */
function aevana_get_wishlist_ids() {
	if ( is_user_logged_in() ) {
		$ids = get_user_meta( get_current_user_id(), '_aevana_wishlist', true );
		return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
	}

	if ( isset( $_COOKIE['aevana_wishlist'] ) ) {
		$ids = json_decode( wp_unslash( $_COOKIE['aevana_wishlist'] ), true ); // phpcs:ignore
		return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
	}

	return array();
}

/**
 * Check if product is in wishlist.
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function aevana_is_in_wishlist( $product_id ) {
	return in_array( (int) $product_id, aevana_get_wishlist_ids(), true );
}

/**
 * Toggle wishlist item.
 *
 * @param int $product_id Product ID.
 * @return bool Added (true) or removed (false).
 */
function aevana_toggle_wishlist( $product_id ) {
	$product_id = absint( $product_id );
	$ids        = aevana_get_wishlist_ids();

	if ( in_array( $product_id, $ids, true ) ) {
		$ids = array_values( array_diff( $ids, array( $product_id ) ) );
		$added = false;
	} else {
		$ids[] = $product_id;
		$added = true;
	}

	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), '_aevana_wishlist', $ids );
	} else {
		setcookie( 'aevana_wishlist', wp_json_encode( $ids ), time() + MONTH_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
		$_COOKIE['aevana_wishlist'] = wp_json_encode( $ids );
	}

	return $added;
}

/**
 * Get wishlist count.
 *
 * @return int
 */
function aevana_wishlist_count() {
	return count( aevana_get_wishlist_ids() );
}
