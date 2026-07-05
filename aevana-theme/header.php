<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><? esc_html_e( 'Skip to main content', 'aevana' ); ?></a>

<div id="page" class="ae-site">

<?php get_template_part( 'template-parts/alert', 'bar' ); ?>

<header class="ae-header" id="ae-header" data-header>
	<div class="ae-header__inner ae-container">
		<div class="ae-header__left">
			<button type="button" class="ae-header__menu-btn ae-mobile-only" aria-label="<? esc_attr_e( 'Open menu', 'aevana' ); ?>" data-mobile-menu-open>
				<?php echo aevana_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ae-header__logo" aria-label="<? esc_attr_e( 'Aevana Home', 'aevana' ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="ae-header__logo-text">Aevana</span>
				<?php endif; ?>
			</a>
		</div>

		<?php get_template_part( 'template-parts/navigation' ); ?>

		<div class="ae-header__actions">
			<button type="button" class="ae-header__icon-btn" aria-label="<? esc_attr_e( 'Search', 'aevana' ); ?>" data-search-open>
				<?php echo aevana_icon( 'search' ); // phpcs:ignore ?>
			</button>

			<a href="<?php echo esc_url( is_user_logged_in() && function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" class="ae-header__icon-btn" aria-label="<? esc_attr_e( 'Account', 'aevana' ); ?>">
				<?php echo aevana_icon( 'user' ); // phpcs:ignore ?>
			</a>

			<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" class="ae-header__icon-btn ae-header__cart" aria-label="<? esc_attr_e( 'Cart', 'aevana' ); ?>">
				<?php echo aevana_icon( 'cart' ); // phpcs:ignore ?>
				<?php
				$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
				?>
				<span class="ae-header__cart-count<?php echo $cart_count ? '' : ' is-hidden'; ?>" data-cart-count><?php echo esc_html( $cart_count ); ?></span>
			</a>
		</div>
	</div>
</header>

<?php get_template_part( 'template-parts/search', 'drawer' ); ?>
<?php get_template_part( 'template-parts/mobile', 'nav-drawer' ); ?>

<div id="ae-toast-container" class="ae-toast-container" aria-live="polite" aria-atomic="true"></div>
