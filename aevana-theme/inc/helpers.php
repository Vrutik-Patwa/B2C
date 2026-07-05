<?php
/**
 * Helper functions
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get theme option with default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function aevana_get_option( $key, $default = '' ) {
	$options = get_option( 'aevana_settings', array() );
	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}

/**
 * Sanitize and get alert bar items.
 *
 * @return array
 */
function aevana_get_alerts() {
	$alerts = aevana_get_option( 'alert_bar_items', array() );
	if ( empty( $alerts ) ) {
		return array(
			array(
				'message' => __( 'Free shipping on orders over ₹1000', 'aevana' ),
				'bg'      => '#f6f4f0',
				'color'   => '#1c1c1c',
			),
		);
	}
	return $alerts;
}

/**
 * Get hero banners from settings.
 *
 * @return array
 */
function aevana_get_hero_banners() {
	$banners = aevana_get_option( 'hero_banners', array() );
	if ( empty( $banners ) ) {
		return array(
			array(
				'image'       => '',
				'tagline'     => __( 'New Collection', 'aevana' ),
				'title'       => __( 'Timeless Elegance', 'aevana' ),
				'description' => __( 'Discover curated pieces crafted for the modern wardrobe.', 'aevana' ),
				'cta_text'    => __( 'Shop Now', 'aevana' ),
				'cta_link'    => wc_get_page_permalink( 'shop' ) ?: home_url( '/shop/' ),
			),
		);
	}
	return $banners;
}

/**
 * Format price with currency symbol.
 *
 * @param float|string $price Price.
 * @return string
 */
function aevana_format_price( $price ) {
	if ( function_exists( 'wc_price' ) ) {
		return wc_price( $price );
	}
	return '₹' . number_format( (float) $price, 0 );
}

/**
 * Calculate discount percentage.
 *
 * @param float $regular Regular price.
 * @param float $sale    Sale price.
 * @return int
 */
function aevana_discount_percent( $regular, $sale ) {
	if ( ! $regular || ! $sale || $sale >= $regular ) {
		return 0;
	}
	return (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
}

/**
 * Check if product is new (within 30 days).
 *
 * @param WC_Product|int $product Product.
 * @return bool
 */
function aevana_is_new_product( $product ) {
	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}
	if ( ! $product ) {
		return false;
	}
	$days = (int) aevana_get_option( 'new_product_days', 30 );
	$created = $product->get_date_created();
	if ( ! $created ) {
		return false;
	}
	return ( time() - $created->getTimestamp() ) < ( $days * DAY_IN_SECONDS );
}

/**
 * Get product badge type.
 *
 * @param WC_Product $product Product.
 * @return string sale|hot|new|''
 */
function aevana_get_product_badge( $product ) {
	if ( ! $product ) {
		return '';
	}
	if ( $product->is_on_sale() ) {
		return 'sale';
	}
	if ( (int) $product->get_total_sales() > 50 ) {
		return 'hot';
	}
	if ( aevana_is_new_product( $product ) ) {
		return 'new';
	}
	return '';
}

/**
 * Render breadcrumb.
 *
 * @param array $crumbs Crumb items [label, url].
 */
function aevana_breadcrumb( $crumbs = array() ) {
	if ( empty( $crumbs ) ) {
		$crumbs = array( array( __( 'Home', 'aevana' ), home_url( '/' ) ) );
		if ( is_shop() || is_product_category() ) {
			$crumbs[] = array( __( 'Shop', 'aevana' ), wc_get_page_permalink( 'shop' ) );
		}
		if ( is_product_category() ) {
			$term = get_queried_object();
			if ( $term ) {
				$crumbs[] = array( $term->name, '' );
			}
		}
		if ( is_product() ) {
			$crumbs[] = array( __( 'Shop', 'aevana' ), wc_get_page_permalink( 'shop' ) );
			$terms = get_the_terms( get_the_ID(), 'product_cat' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$crumbs[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
			}
			$crumbs[] = array( get_the_title(), '' );
		}
	}
	?>
	<nav class="ae-breadcrumb" aria-label="<? esc_attr_e( 'Breadcrumb', 'aevana' ); ?>">
		<div class="ae-container">
			<ol class="ae-breadcrumb__list">
				<?php foreach ( $crumbs as $i => $crumb ) : ?>
					<li class="ae-breadcrumb__item">
						<?php if ( ! empty( $crumb[1] ) && $i < count( $crumbs ) - 1 ) : ?>
							<a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a>
							<span class="ae-breadcrumb__sep" aria-hidden="true">&gt;</span>
						<?php else : ?>
							<span class="ae-breadcrumb__current" aria-current="page"><?php echo esc_html( $crumb[0] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</nav>
	<?php
}

/**
 * SVG icon helper.
 *
 * @param string $name Icon name.
 * @return string
 */
function aevana_icon( $name ) {
	$icons = array(
		'search'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3-3"/></svg>',
		'user'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>',
		'cart'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6L5 3H2"/></svg>',
		'heart'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s-8-4.5-8-11a5 5 0 0110 0c0 6.5-8 11-8 11z"/></svg>',
		'heart-filled' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-8-4.5-8-11a5 5 0 0110 0c0 6.5-8 11-8 11z"/></svg>',
		'menu'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'close'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
		'chevron-left'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>',
		'chevron-right' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>',
		'home'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>',
		'shop'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 9l2-4h14l2 4"/><path d="M5 9v11h14V9"/><path d="M9 9v11M15 9v11"/></svg>',
		'trending'=> '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 2l2 7h7l-5.5 4 2 7L12 16l-5.5 4 2-7L3 9h7z"/></svg>',
		'grid'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>',
		'check'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Footer menu fallback 1.
 */
function aevana_footer_fallback_1() {
	$links = array(
		home_url( '/help/' )       => __( 'Help / FAQ', 'aevana' ),
		home_url( '/contact/' )    => __( 'Contact Us', 'aevana' ),
		home_url( '/shipping/' )   => __( 'Shipping & Delivery', 'aevana' ),
		home_url( '/returns/' )    => __( 'Returns & Exchanges', 'aevana' ),
		home_url( '/size-guide/' ) => __( 'Size Guide', 'aevana' ),
	);
	echo '<ul class="ae-footer__links">';
	foreach ( $links as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback 2.
 */
function aevana_footer_fallback_2() {
	$links = array(
		home_url( '/about/' )   => __( 'About Us', 'aevana' ),
		home_url( '/terms/' )   => __( 'Terms & Conditions', 'aevana' ),
		home_url( '/privacy/' ) => __( 'Privacy Policy', 'aevana' ),
	);
	echo '<ul class="ae-footer__links">';
	foreach ( $links as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
