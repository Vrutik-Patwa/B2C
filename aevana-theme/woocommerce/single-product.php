<?php
/**
 * Single product override
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

while ( have_posts() ) :
	the_post();
	global $product;
	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) {
		continue;
	}

	$gallery_ids = array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() );
	$gallery_ids = array_filter( $gallery_ids );
	?>
	<main id="main-content" class="ae-main ae-single-product">
		<?php aevana_breadcrumb(); ?>

		<div class="ae-container ae-single-product__grid ae-section">
			<div class="ae-product-gallery" data-product-gallery>
				<div class="ae-product-gallery__stage">
					<?php
					$main_id = ! empty( $gallery_ids ) ? reset( $gallery_ids ) : 0;
					if ( $main_id ) {
						echo wp_get_attachment_image( $main_id, 'aevana-product', false, array( 'class' => 'ae-product-gallery__main', 'data-gallery-main' => '', 'loading' => 'eager' ) );
					} else {
						echo wc_placeholder_img( 'aevana-product' );
					}
					?>
					<button type="button" class="ae-product-gallery__arrow ae-product-gallery__arrow--prev" data-gallery-prev aria-label="<? esc_attr_e( 'Previous image', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-left' ); // phpcs:ignore ?></button>
					<button type="button" class="ae-product-gallery__arrow ae-product-gallery__arrow--next" data-gallery-next aria-label="<? esc_attr_e( 'Next image', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-right' ); // phpcs:ignore ?></button>
				</div>
				<?php if ( count( $gallery_ids ) > 1 ) : ?>
					<div class="ae-product-gallery__thumbs">
						<?php foreach ( $gallery_ids as $i => $img_id ) : ?>
							<button type="button" class="ae-product-gallery__thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" data-gallery-thumb="<?php echo esc_attr( $img_id ); ?>">
								<?php echo wp_get_attachment_image( $img_id, 'thumbnail' ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="ae-product-summary">
				<?php if ( aevana_get_option( 'live_viewers_enabled', false ) ) : ?>
					<p class="ae-live-viewers"><span class="ae-live-viewers__dot"></span><?php printf( esc_html__( '%d people viewing this', 'aevana' ), wp_rand( 12, 150 ) ); ?></p>
				<?php endif; ?>

				<h1 class="ae-product-summary__title"><?php the_title(); ?></h1>

				<?php if ( $product->get_average_rating() > 0 ) : ?>
					<div class="ae-product-summary__rating">
						<span class="ae-stars" style="--rating: <?php echo esc_attr( $product->get_average_rating() ); ?>"></span>
						<span class="ae-product-summary__rating-num"><?php echo esc_html( $product->get_average_rating() ); ?></span>
						<a href="#reviews" class="ae-product-summary__review-link"><?php printf( esc_html( _n( '%d review', '%d reviews', $product->get_review_count(), 'aevana' ) ), $product->get_review_count() ); ?></a>
					</div>
				<?php endif; ?>

				<div class="ae-product-summary__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

				<?php woocommerce_template_single_add_to_cart(); ?>

				<ul class="ae-trust-list">
					<li><?php esc_html_e( '✓ 30-day easy returns', 'aevana' ); ?></li>
					<li><?php esc_html_e( '✓ Free shipping on orders over ₹1000', 'aevana' ); ?></li>
					<li><?php esc_html_e( '✓ Secure checkout (SSL encrypted)', 'aevana' ); ?></li>
					<li><?php esc_html_e( '✓ Authentic products, guaranteed', 'aevana' ); ?></li>
				</ul>

				<div class="ae-accordion" data-accordion>
					<div class="ae-accordion__item is-open">
						<button type="button" class="ae-accordion__header" aria-expanded="true"><? esc_html_e( 'Description', 'aevana' ); ?></button>
						<div class="ae-accordion__body"><?php the_content(); ?></div>
					</div>
					<div class="ae-accordion__item">
						<button type="button" class="ae-accordion__header" aria-expanded="false"><? esc_html_e( 'Shipping & Returns', 'aevana' ); ?></button>
						<div class="ae-accordion__body">
							<p><? esc_html_e( 'Estimated delivery: 3–5 business days. Free shipping on orders over ₹1000. 30-day return window.', 'aevana' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<section class="ae-section ae-related">
			<div class="ae-container">
				<h2 class="ae-section__title"><? esc_html_e( 'You May Also Like', 'aevana' ); ?></h2>
				<div class="ae-products-grid">
					<?php
					$related = wc_get_related_products( $product->get_id(), 4 );
					foreach ( $related as $related_id ) {
						$GLOBALS['product'] = wc_get_product( $related_id );
						get_template_part( 'template-parts/product', 'card' );
					}
					?>
				</div>
			</div>
		</section>

		<section class="ae-section ae-reviews" id="reviews">
			<div class="ae-container">
				<h2 class="ae-section__title"><? esc_html_e( 'Customer Reviews', 'aevana' ); ?></h2>
				<?php comments_template(); ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer( 'shop' );
