<?php
/**
 * Template Name: Help / FAQ
 *
 * @package Aevana
 */

get_header();
$faqs = array(
	__( 'Shipping & Delivery', 'aevana' ) => array(
		array( __( 'Do you offer free shipping?', 'aevana' ), __( 'Yes, we offer free shipping on orders over ₹1000. Standard delivery takes 3-5 business days.', 'aevana' ) ),
		array( __( 'How can I track my order?', 'aevana' ), __( 'Once shipped, you will receive a tracking link via email. You can also track from your account.', 'aevana' ) ),
	),
	__( 'Returns & Exchanges', 'aevana' ) => array(
		array( __( 'What is your return policy?', 'aevana' ), __( 'We offer a 30-day return window on unused items with original tags attached.', 'aevana' ) ),
	),
);
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section" style="max-width:900px">
		<h1 class="ae-page-content__title"><? esc_html_e( 'Help Center', 'aevana' ); ?></h1>
		<p class="ae-muted"><? esc_html_e( 'Frequently Asked Questions', 'aevana' ); ?></p>

		<?php foreach ( $faqs as $group => $items ) : ?>
			<h2 style="font-size:18px;margin-top:32px"><?php echo esc_html( $group ); ?></h2>
			<div class="ae-accordion" data-accordion>
				<?php foreach ( $items as $faq ) : ?>
					<div class="ae-accordion__item">
						<button type="button" class="ae-accordion__header" aria-expanded="false"><?php echo esc_html( $faq[0] ); ?></button>
						<div class="ae-accordion__body"><?php echo esc_html( $faq[1] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<section style="margin-top:48px;text-align:center">
			<h2 style="font-size:18px"><? esc_html_e( "Didn't find what you're looking for?", 'aevana' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Contact Us', 'aevana' ); ?></a>
		</section>
	</div>
</main>

<?php get_footer(); ?>
