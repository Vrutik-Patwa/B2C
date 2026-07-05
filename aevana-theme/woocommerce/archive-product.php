<?php
/**
 * Shop archive override
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

<main id="main-content" class="ae-main ae-shop-page">
	<?php aevana_breadcrumb(); ?>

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

	<div class="ae-shop-layout">
		<?php get_template_part( 'template-parts/shop/filter', 'panel' ); ?>

		<div class="ae-shop-content">
			<div class="ae-filter-bar" data-filter-bar>
				<div class="ae-filter-bar__inner ae-container">
					<span class="ae-filter-bar__count ae-desktop-only" data-result-count>
						<?php
						global $wp_query;
						printf( esc_html( _n( '%d product found', '%d products found', $wp_query->found_posts, 'aevana' ) ), (int) $wp_query->found_posts );
						?>
					</span>
					<button type="button" class="ae-filter-bar__toggle ae-mobile-only" data-filter-toggle>
						<? esc_html_e( 'Filters', 'aevana' ); ?>
					</button>
					<div class="ae-filter-bar__sort">
						<label for="ae-sort" class="ae-filter-bar__sort-label ae-desktop-only"><? esc_html_e( 'Sort by', 'aevana' ); ?></label>
						<select id="ae-sort" class="ae-select" data-shop-sort>
							<option value="date"><? esc_html_e( 'Newest Arrivals', 'aevana' ); ?></option>
							<option value="popularity"><? esc_html_e( 'Best Selling', 'aevana' ); ?></option>
							<option value="price"><? esc_html_e( 'Price: Low to High', 'aevana' ); ?></option>
							<option value="price-desc"><? esc_html_e( 'Price: High to Low', 'aevana' ); ?></option>
							<option value="rating"><? esc_html_e( 'Rating: High to Low', 'aevana' ); ?></option>
						</select>
					</div>
				</div>
			</div>

			<div class="ae-active-filters ae-container" data-active-filters hidden></div>

			<div class="ae-container ae-section">
				<?php if ( woocommerce_product_loop() ) : ?>
					<div class="ae-products-grid ae-products-grid--shop" data-products-grid>
						<?php
						while ( have_posts() ) {
							the_post();
							get_template_part( 'template-parts/product', 'card' );
						}
						?>
					</div>
					<div class="ae-infinite-scroll" data-infinite-scroll>
						<div class="ae-spinner" data-loading-spinner hidden></div>
						<p class="ae-infinite-scroll__end" data-end-message hidden><? esc_html_e( 'No more products', 'aevana' ); ?></p>
					</div>
				<?php else : ?>
					<div class="ae-no-results">
						<p><? esc_html_e( 'No products found. Try adjusting your filters.', 'aevana' ); ?></p>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Browse All', 'aevana' ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer( 'shop' );
