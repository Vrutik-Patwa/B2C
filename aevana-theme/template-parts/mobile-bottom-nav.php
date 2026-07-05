<?php
/**
 * Mobile bottom navigation
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

$items = array(
	array( 'url' => home_url( '/' ), 'label' => __( 'Home', 'aevana' ), 'icon' => 'home', 'match' => 'home' ),
	array( 'url' => wc_get_page_permalink( 'shop' ) ?: home_url( '/shop/' ), 'label' => __( 'Shop', 'aevana' ), 'icon' => 'shop', 'match' => 'shop' ),
	array( 'url' => add_query_arg( 'filter', 'trending', wc_get_page_permalink( 'shop' ) ), 'label' => __( 'Trending', 'aevana' ), 'icon' => 'trending', 'match' => 'trending' ),
	array( 'url' => home_url( '/categories/' ), 'label' => __( 'Category', 'aevana' ), 'icon' => 'grid', 'match' => 'categories' ),
	array( 'url' => home_url( '/wishlist/' ), 'label' => __( 'Wishlist', 'aevana' ), 'icon' => 'heart', 'match' => 'wishlist' ),
);

$request = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' ); // phpcs:ignore
?>
<nav class="ae-bottom-nav ae-mobile-only" aria-label="<? esc_attr_e( 'Mobile bottom navigation', 'aevana' ); ?>">
	<?php foreach ( $items as $item ) :
		$active = ( 'home' === $item['match'] && ( '' === $request || 'home' === $request ) ) ||
			( false !== strpos( $request, $item['match'] ) );
		?>
		<a href="<?php echo esc_url( $item['url'] ); ?>" class="ae-bottom-nav__item<?php echo $active ? ' is-active' : ''; ?>">
			<span class="ae-bottom-nav__icon"><?php echo aevana_icon( $item['icon'] ); // phpcs:ignore ?></span>
			<span class="ae-bottom-nav__label"><?php echo esc_html( $item['label'] ); ?></span>
		</a>
	<?php endforeach; ?>
</nav>
