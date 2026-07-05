<?php
/**
 * Primary navigation
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

$nav_items = array(
	home_url( '/' )           => __( 'Home', 'aevana' ),
	wc_get_page_permalink( 'shop' ) ?: home_url( '/shop/' ) => __( 'Shop', 'aevana' ),
	home_url( '/categories/' ) => __( 'Categories', 'aevana' ),
	home_url( '/about/' )     => __( 'About Us', 'aevana' ),
	home_url( '/contact/' )   => __( 'Contact', 'aevana' ),
);
?>
<nav class="ae-nav ae-desktop-only" aria-label="<? esc_attr_e( 'Primary navigation', 'aevana' ); ?>">
	<ul class="ae-nav__list">
		<?php foreach ( $nav_items as $url => $label ) :
			$active = ( trailingslashit( $url ) === trailingslashit( home_url( add_query_arg( array() ) ) ) ) ||
				( '/' !== parse_url( $url, PHP_URL_PATH ) && 0 === strpos( $_SERVER['REQUEST_URI'], parse_url( $url, PHP_URL_PATH ) ) ); // phpcs:ignore
			?>
			<li class="ae-nav__item">
				<a href="<?php echo esc_url( $url ); ?>" class="ae-nav__link<?php echo $active ? ' is-active' : ''; ?>"><?php echo esc_html( $label ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
