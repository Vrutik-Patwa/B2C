<?php
/**
 * Mobile navigation drawer
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

$nav_items = array(
	home_url( '/' )              => __( 'Home', 'aevana' ),
	wc_get_page_permalink( 'shop' ) ?: home_url( '/shop/' ) => __( 'Shop', 'aevana' ),
	home_url( '/categories/' )   => __( 'Categories', 'aevana' ),
	home_url( '/about/' )        => __( 'About Us', 'aevana' ),
	home_url( '/contact/' )      => __( 'Contact', 'aevana' ),
);
if ( is_user_logged_in() ) {
	$nav_items[ wc_get_page_permalink( 'myaccount' ) ] = __( 'Account', 'aevana' );
}
?>
<div class="ae-drawer-overlay" data-mobile-menu-overlay hidden></div>
<aside class="ae-mobile-drawer" id="ae-mobile-drawer" data-mobile-menu hidden aria-label="<? esc_attr_e( 'Mobile navigation', 'aevana' ); ?>">
	<div class="ae-mobile-drawer__header">
		<span class="ae-mobile-drawer__logo">Aevana</span>
		<button type="button" class="ae-mobile-drawer__close" aria-label="<? esc_attr_e( 'Close menu', 'aevana' ); ?>" data-mobile-menu-close>
			<?php echo aevana_icon( 'close' ); // phpcs:ignore ?>
		</button>
	</div>
	<nav class="ae-mobile-drawer__nav">
		<ul>
			<?php foreach ( $nav_items as $url => $label ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<hr class="ae-mobile-drawer__divider" />
	<nav class="ae-mobile-drawer__secondary">
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/help/' ) ); ?>"><? esc_html_e( 'Help', 'aevana' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>"><? esc_html_e( 'Returns', 'aevana' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/shipping/' ) ); ?>"><? esc_html_e( 'Shipping', 'aevana' ); ?></a></li>
		</ul>
	</nav>
	<?php if ( is_user_logged_in() ) : ?>
		<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="ae-btn-secondary ae-btn-full ae-mobile-drawer__logout"><? esc_html_e( 'Logout', 'aevana' ); ?></a>
	<?php endif; ?>
</aside>
