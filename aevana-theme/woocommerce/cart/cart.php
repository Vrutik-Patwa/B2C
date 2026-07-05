<?php
/**
 * Cart page override
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="ae-main ae-cart-page">
	<div class="ae-cart-tabs ae-container">
		<button type="button" class="ae-cart-tabs__btn is-active" data-cart-tab="bag">
			<? esc_html_e( 'Add to Bag', 'aevana' ); ?>
			<span>(<?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>)</span>
		</button>
		<button type="button" class="ae-cart-tabs__btn" data-cart-tab="wishlist">
			<? esc_html_e( 'Wishlist', 'aevana' ); ?>
			<span>(<?php echo esc_html( aevana_wishlist_count() ); ?>)</span>
		</button>
	</div>

	<div class="ae-container ae-section ae-cart-layout">
		<div class="ae-cart-items" data-cart-tab-content="bag">
			<?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>
				<?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
					$_product = $cart_item['data'];
					if ( ! $_product || ! $_product->exists() ) {
						continue;
					}
					?>
					<div class="ae-cart-item">
						<a href="<?php echo esc_url( $_product->get_permalink() ); ?>" class="ae-cart-item__image">
							<?php echo $_product->get_image( 'thumbnail' ); // phpcs:ignore ?>
						</a>
						<div class="ae-cart-item__details">
							<a href="<?php echo esc_url( $_product->get_permalink() ); ?>" class="ae-cart-item__name"><?php echo esc_html( $_product->get_name() ); ?></a>
							<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore ?>
							<div class="ae-cart-item__price"><?php echo wp_kses_post( WC()->cart->get_product_price( $_product ) ); ?></div>
							<div class="ae-quantity-stepper">
								<button type="button" data-qty-minus aria-label="<? esc_attr_e( 'Decrease quantity', 'aevana' ); ?>">−</button>
								<input type="number" value="<?php echo esc_attr( $cart_item['quantity'] ); ?>" min="1" readonly />
								<button type="button" data-qty-plus aria-label="<? esc_attr_e( 'Increase quantity', 'aevana' ); ?>">+</button>
							</div>
							<div class="ae-cart-item__actions">
								<button type="button" class="ae-link ae-link--gold" data-move-wishlist data-product-id="<?php echo esc_attr( $_product->get_id() ); ?>"><? esc_html_e( 'Move to Wishlist', 'aevana' ); ?></button>
								<a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="ae-link ae-link--red"><? esc_html_e( 'Remove', 'aevana' ); ?></a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="ae-empty-state">
					<p><? esc_html_e( 'Your cart is empty', 'aevana' ); ?></p>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Continue Shopping', 'aevana' ); ?></a>
				</div>
			<?php endif; ?>
		</div>

		<div class="ae-cart-items" data-cart-tab-content="wishlist" hidden>
			<?php
			$wishlist_ids = aevana_get_wishlist_ids();
			if ( ! empty( $wishlist_ids ) ) :
				foreach ( $wishlist_ids as $pid ) :
					$wl_product = wc_get_product( $pid );
					if ( ! $wl_product ) {
						continue;
					}
					?>
					<div class="ae-cart-item">
						<a href="<?php echo esc_url( $wl_product->get_permalink() ); ?>" class="ae-cart-item__image"><?php echo $wl_product->get_image( 'thumbnail' ); // phpcs:ignore ?></a>
						<div class="ae-cart-item__details">
							<a href="<?php echo esc_url( $wl_product->get_permalink() ); ?>" class="ae-cart-item__name"><?php echo esc_html( $wl_product->get_name() ); ?></a>
							<div class="ae-cart-item__price"><?php echo wp_kses_post( $wl_product->get_price_html() ); ?></div>
							<div class="ae-cart-item__actions">
								<button type="button" class="ae-link ae-link--gold" data-quick-add data-product-id="<?php echo esc_attr( $pid ); ?>"><? esc_html_e( 'Add to Cart', 'aevana' ); ?></button>
								<button type="button" class="ae-link ae-link--red" data-wishlist-toggle data-product-id="<?php echo esc_attr( $pid ); ?>"><? esc_html_e( 'Remove', 'aevana' ); ?></button>
							</div>
						</div>
					</div>
				<?php endforeach; else : ?>
				<div class="ae-empty-state">
					<p><? esc_html_e( 'Your wishlist is empty', 'aevana' ); ?></p>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Explore Products', 'aevana' ); ?></a>
				</div>
			<?php endif; ?>
		</div>

		<aside class="ae-order-summary">
			<h3 class="ae-order-summary__title"><? esc_html_e( 'Order Summary', 'aevana' ); ?></h3>
			<div class="ae-order-summary__row">
				<span><? esc_html_e( 'Subtotal:', 'aevana' ); ?></span>
				<span><?php echo WC()->cart ? wp_kses_post( WC()->cart->get_cart_subtotal() ) : '—'; ?></span>
			</div>
			<div class="ae-order-summary__row">
				<span><? esc_html_e( 'Shipping:', 'aevana' ); ?></span>
				<span><?php esc_html_e( 'Calculated at checkout', 'aevana' ); ?></span>
			</div>
			<div class="ae-order-summary__divider"></div>
			<div class="ae-order-summary__row ae-order-summary__total">
				<span><? esc_html_e( 'Total:', 'aevana' ); ?></span>
				<span><?php echo WC()->cart ? wp_kses_post( WC()->cart->get_total() ) : '—'; ?></span>
			</div>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="ae-btn-primary ae-btn-full"><? esc_html_e( 'Proceed to Checkout', 'aevana' ); ?></a>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-order-summary__continue"><? esc_html_e( 'Continue Shopping', 'aevana' ); ?></a>
		</aside>
	</div>
</main>

<?php get_footer(); ?>
