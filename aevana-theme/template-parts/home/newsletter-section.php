<?php
/**
 * Newsletter section
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

$title = aevana_get_option( 'newsletter_title', __( 'Join Our Newsletter', 'aevana' ) );
?>
<section class="ae-section ae-newsletter">
	<div class="ae-container ae-newsletter__inner">
		<h2 class="ae-section__title ae-newsletter__title"><?php echo esc_html( $title ); ?></h2>
		<p class="ae-newsletter__desc"><? esc_html_e( 'Get exclusive offers, new arrivals, and curated collections delivered to your inbox.', 'aevana' ); ?></p>
		<form class="ae-newsletter__form" data-newsletter-form novalidate>
			<input type="email" name="email" placeholder="<? esc_attr_e( 'Enter your email', 'aevana' ); ?>" required aria-label="<? esc_attr_e( 'Email address', 'aevana' ); ?>" />
			<button type="submit" class="ae-btn-primary"><? esc_html_e( 'Subscribe', 'aevana' ); ?></button>
			<p class="ae-form-error" data-form-error hidden></p>
		</form>
	</div>
</section>
