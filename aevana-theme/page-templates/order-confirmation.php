<?php
/**
 * Template Name: Order Confirmation
 *
 * @package Aevana
 */

get_header();

$order_id = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0; // phpcs:ignore
$order    = $order_id ? wc_get_order( $order_id ) : null;
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section ae-confirmation">
		<div class="ae-confirmation__icon"><?php echo aevana_icon( 'check' ); // phpcs:ignore ?></div>
		<h1 class="ae-confirmation__title"><? esc_html_e( 'Order Placed Successfully! ✓', 'aevana' ); ?></h1>

		<?php if ( $order ) : ?>
			<div class="ae-confirmation__details">
				<p><strong><? esc_html_e( 'Order ID:', 'aevana' ); ?></strong> <?php echo esc_html( $order->get_order_number() ); ?></p>
				<p><?php echo esc_html( $order->get_date_created()->date_i18n( get_option( 'date_format' ) ) ); ?></p>
				<p class="ae-success"><?php printf( esc_html__( 'Payment Status: %s', 'aevana' ), esc_html( wc_get_order_status_name( $order->get_status() ) ) ); ?></p>
				<p class="ae-muted"><? esc_html_e( 'Estimated Delivery: 3–5 business days', 'aevana' ); ?></p>
			</div>
		<?php else : ?>
			<p class="ae-muted"><? esc_html_e( 'A confirmation email has been sent to your email address.', 'aevana' ); ?></p>
		<?php endif; ?>

		<div class="ae-confirmation__actions">
			<?php if ( $order ) : ?>
				<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="ae-btn-primary ae-btn-full"><? esc_html_e( 'View Order Details', 'aevana' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/track-order/' ) ); ?>" class="ae-btn-secondary ae-btn-full"><? esc_html_e( 'Track Package', 'aevana' ); ?></a>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-secondary ae-btn-full"><? esc_html_e( 'Continue Shopping', 'aevana' ); ?></a>
		</div>
	</div>
</main>

<?php get_footer(); ?>
