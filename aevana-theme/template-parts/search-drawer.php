<?php
/**
 * Search drawer
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ae-search-drawer" id="ae-search-drawer" data-search-drawer hidden>
	<div class="ae-search-drawer__inner ae-container">
		<form role="search" class="ae-search-drawer__form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<label for="ae-search-input" class="screen-reader-text"><? esc_html_e( 'Search products', 'aevana' ); ?></label>
			<input type="search" id="ae-search-input" name="s" class="ae-search-drawer__input" placeholder="<? esc_attr_e( 'Search products, categories...', 'aevana' ); ?>" autocomplete="off" data-search-input />
			<input type="hidden" name="post_type" value="product" />
		</form>
		<div class="ae-search-drawer__results" data-search-results hidden></div>
	</div>
</div>
