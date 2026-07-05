<?php
/**
 * Product grid section (New Arrivals / Best Sellers)
 *
 * @package Aevana
 * @var string $type Section type: new-arrivals|best-sellers
 */

defined( 'ABSPATH' ) || exit;

$type = $args['type'] ?? 'new-arrivals';

if ( 'best-sellers' === $type ) {
	if ( ! aevana_get_option( 'bestsellers_enabled', true ) ) {
		return;
	}
	$title    = aevana_get_option( 'bestsellers_title', __( 'Best Sellers', 'aevana' ) );
	$count    = (int) aevana_get_option( 'bestsellers_count', 8 );
	$products = aevana_get_best_sellers( $count );
	$view_url = add_query_arg( 'filter', 'best-sellers', wc_get_page_permalink( 'shop' ) );
} else {
	if ( ! aevana_get_option( 'new_arrivals_enabled', true ) ) {
		return;
	}
	$title    = aevana_get_option( 'new_arrivals_title', __( 'New Arrivals', 'aevana' ) );
	$count    = (int) aevana_get_option( 'new_arrivals_count', 8 );
	$products = aevana_get_new_arrivals( $count );
	$view_url = add_query_arg( 'filter', 'new-arrivals', wc_get_page_permalink( 'shop' ) );
}

if ( empty( $products ) ) {
	return;
}
?>
<section class="ae-section ae-product-section">
	<div class="ae-container">
		<h2 class="ae-section__title"><?php echo esc_html( $title ); ?></h2>
		<div class="swiper ae-product-carousel" data-product-carousel>
			<div class="swiper-wrapper ae-products-grid">
				<?php foreach ( $products as $product ) :
					$GLOBALS['product'] = $product;
					?>
					<div class="swiper-slide">
						<?php get_template_part( 'template-parts/product', 'card' ); ?>
					</div>
				<?php endforeach; ?>
				<div class="swiper-slide">
					<a href="<?php echo esc_url( $view_url ); ?>" class="ae-view-all-card">
						<span class="ae-view-all-card__text"><? esc_html_e( 'View All', 'aevana' ); ?></span>
						<span class="ae-view-all-card__arrow"><?php echo aevana_icon( 'chevron-right' ); // phpcs:ignore ?></span>
					</a>
				</div>
			</div>
			<button type="button" class="ae-carousel-arrow ae-carousel-arrow--prev" aria-label="<? esc_attr_e( 'Previous', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-left' ); // phpcs:ignore ?></button>
			<button type="button" class="ae-carousel-arrow ae-carousel-arrow--next" aria-label="<? esc_attr_e( 'Next', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-right' ); // phpcs:ignore ?></button>
		</div>
	</div>
</section>
