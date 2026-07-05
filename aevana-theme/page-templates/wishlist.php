<?php
/**
 * Wishlist page
 *
 * @package Aevana
 */

get_header();
$wishlist_ids = aevana_get_wishlist_ids();
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section">
		<h1 class="ae-page-content__title"><? esc_html_e( 'My Wishlist', 'aevana' ); ?></h1>

		<?php if ( ! empty( $wishlist_ids ) ) : ?>
			<div class="ae-products-grid">
				<?php
				foreach ( $wishlist_ids as $pid ) {
					$GLOBALS['product'] = wc_get_product( $pid );
					if ( $GLOBALS['product'] ) {
						get_template_part( 'template-parts/product', 'card' );
					}
				}
				?>
			</div>
		<?php else : ?>
			<div class="ae-empty-state">
				<p><? esc_html_e( 'Your wishlist is empty', 'aevana' ); ?></p>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Explore Products', 'aevana' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
