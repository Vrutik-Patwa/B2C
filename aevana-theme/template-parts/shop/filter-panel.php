<?php
/**
 * Shop filter panel
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

$sizes   = array( 'XS', 'S', 'M', 'L', 'XL', 'XXL' );
$colors  = array( 'Black' => '#1c1c1c', 'White' => '#ffffff', 'Navy' => '#1a2a4a', 'Red' => '#c0392b', 'Gold' => '#b08d57', 'Beige' => '#e8e6e1' );
$cats    = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0 ) );
?>
<aside class="ae-filter-panel" id="ae-filter-panel" data-filter-panel aria-label="<? esc_attr_e( 'Product filters', 'aevana' ); ?>">
	<div class="ae-filter-panel__overlay ae-mobile-only" data-filter-close></div>
	<div class="ae-filter-panel__inner">
		<div class="ae-filter-panel__header ae-mobile-only">
			<h2><? esc_html_e( 'Filters', 'aevana' ); ?></h2>
			<button type="button" data-filter-close aria-label="<? esc_attr_e( 'Close filters', 'aevana' ); ?>"><?php echo aevana_icon( 'close' ); // phpcs:ignore ?></button>
		</div>

		<div class="ae-filter-panel__top">
			<button type="button" class="ae-filter-panel__clear" data-filter-clear><? esc_html_e( 'Clear all', 'aevana' ); ?></button>
		</div>

		<div class="ae-filter-group" data-filter-group>
			<button type="button" class="ae-filter-group__header" aria-expanded="true">
				<? esc_html_e( 'Availability', 'aevana' ); ?>
				<span class="ae-filter-group__chevron"></span>
			</button>
			<div class="ae-filter-group__body">
				<label class="ae-checkbox">
					<input type="checkbox" name="in_stock" value="1" data-filter-in-stock />
					<span><? esc_html_e( 'In Stock Only', 'aevana' ); ?></span>
				</label>
			</div>
		</div>

		<div class="ae-filter-group" data-filter-group>
			<button type="button" class="ae-filter-group__header" aria-expanded="true">
				<? esc_html_e( 'Price', 'aevana' ); ?>
				<span class="ae-filter-group__chevron"></span>
			</button>
			<div class="ae-filter-group__body">
				<div class="ae-price-range">
					<input type="number" placeholder="<? esc_attr_e( 'Min', 'aevana' ); ?>" data-filter-min-price min="0" />
					<input type="number" placeholder="<? esc_attr_e( 'Max', 'aevana' ); ?>" data-filter-max-price min="0" />
				</div>
				<p class="ae-price-range__display" data-price-display></p>
			</div>
		</div>

		<div class="ae-filter-group" data-filter-group>
			<button type="button" class="ae-filter-group__header" aria-expanded="true">
				<? esc_html_e( 'Size', 'aevana' ); ?>
				<span class="ae-filter-group__chevron"></span>
			</button>
			<div class="ae-filter-group__body">
				<div class="ae-size-pills">
					<?php foreach ( $sizes as $size ) : ?>
						<button type="button" class="ae-size-pill" data-filter-size="<?php echo esc_attr( $size ); ?>"><?php echo esc_html( $size ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="ae-filter-group" data-filter-group>
			<button type="button" class="ae-filter-group__header" aria-expanded="true">
				<? esc_html_e( 'Color', 'aevana' ); ?>
				<span class="ae-filter-group__chevron"></span>
			</button>
			<div class="ae-filter-group__body">
				<div class="ae-color-swatches">
					<?php foreach ( $colors as $name => $hex ) : ?>
						<button type="button" class="ae-color-swatch" data-filter-color="<?php echo esc_attr( strtolower( $name ) ); ?>" style="background-color: <?php echo esc_attr( $hex ); ?>" title="<?php echo esc_attr( $name ); ?>" aria-label="<?php echo esc_attr( $name ); ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) : ?>
		<div class="ae-filter-group" data-filter-group>
			<button type="button" class="ae-filter-group__header" aria-expanded="true">
				<? esc_html_e( 'Category', 'aevana' ); ?>
				<span class="ae-filter-group__chevron"></span>
			</button>
			<div class="ae-filter-group__body">
				<?php foreach ( $cats as $cat ) : ?>
					<label class="ae-checkbox">
						<input type="checkbox" name="category[]" value="<?php echo esc_attr( $cat->slug ); ?>" data-filter-category />
						<span><?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->count ); ?>)</span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<div class="ae-filter-panel__footer">
			<button type="button" class="ae-btn-secondary ae-btn-full" data-filter-clear><? esc_html_e( 'Clear All', 'aevana' ); ?></button>
			<button type="button" class="ae-btn-primary ae-btn-full" data-filter-apply><? esc_html_e( 'Apply Filter', 'aevana' ); ?></button>
		</div>
	</div>
</aside>
