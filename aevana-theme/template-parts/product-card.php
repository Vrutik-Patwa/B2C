<?php
/**
 * Product card component
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product ) {
	return;
}

$product_id   = $product->get_id();
$permalink    = $product->get_permalink();
$badge        = aevana_get_product_badge( $product );
$in_wishlist  = aevana_is_in_wishlist( $product_id );
$gallery_ids  = $product->get_gallery_image_ids();
$secondary_id = ! empty( $gallery_ids ) ? $gallery_ids[0] : 0;
$regular      = (float) $product->get_regular_price();
$sale         = (float) $product->get_sale_price();
$discount     = aevana_discount_percent( $regular, $sale );
?>
<article class="ae-product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
	<div class="ae-product-card__media">
		<a href="<?php echo esc_url( $permalink ); ?>" class="ae-product-card__image-link" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'aevana-product', array( 'class' => 'ae-product-card__img ae-product-card__img--primary', 'loading' => 'lazy' ) ); // phpcs:ignore ?>
			<?php if ( $secondary_id ) : ?>
				<?php echo wp_get_attachment_image( $secondary_id, 'aevana-product', false, array( 'class' => 'ae-product-card__img ae-product-card__img--secondary', 'loading' => 'lazy' ) ); ?>
			<?php endif; ?>
		</a>

		<?php if ( $badge ) : ?>
			<span class="ae-product-card__badge ae-product-card__badge--<?php echo esc_attr( $badge ); ?>">
				<?php
				if ( 'sale' === $badge ) {
					esc_html_e( 'Sale', 'aevana' );
				} elseif ( 'hot' === $badge ) {
					esc_html_e( 'Hot', 'aevana' );
				} else {
					esc_html_e( 'New', 'aevana' );
				}
				?>
			</span>
		<?php endif; ?>

		<button type="button"
			class="ae-product-card__wishlist<?php echo $in_wishlist ? ' is-active' : ''; ?>"
			data-wishlist-toggle
			data-product-id="<?php echo esc_attr( $product_id ); ?>"
			aria-label="<?php echo $in_wishlist ? esc_attr__( 'Remove from wishlist', 'aevana' ) : esc_attr__( 'Add to wishlist', 'aevana' ); ?>"
			aria-pressed="<?php echo $in_wishlist ? 'true' : 'false'; ?>">
			<?php echo $in_wishlist ? aevana_icon( 'heart-filled' ) : aevana_icon( 'heart' ); // phpcs:ignore ?>
		</button>

		<button type="button" class="ae-product-card__quick-add" data-quick-add data-product-id="<?php echo esc_attr( $product_id ); ?>">
			<?php esc_html_e( 'Add to Bag', 'aevana' ); ?>
		</button>
	</div>

	<div class="ae-product-card__info">
		<h3 class="ae-product-card__title">
			<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h3>

		<?php if ( $product->get_average_rating() > 0 ) : ?>
			<div class="ae-product-card__rating" aria-label="<?php echo esc_attr( sprintf( __( 'Rated %s out of 5', 'aevana' ), $product->get_average_rating() ) ); ?>">
				<span class="ae-stars" style="--rating: <?php echo esc_attr( $product->get_average_rating() ); ?>"></span>
				<span class="ae-product-card__review-count">(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</div>
		<?php endif; ?>

		<div class="ae-product-card__price">
			<span class="ae-product-card__price-current"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $discount > 0 ) : ?>
				<span class="ae-product-card__discount"><?php echo esc_html( $discount ); ?>% OFF</span>
			<?php endif; ?>
		</div>
	</div>
</article>
