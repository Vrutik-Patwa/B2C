<?php
/**
 * Template Name: UPI Payment
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

get_header();

$order_id = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0; // phpcs:ignore
$order    = $order_id ? wc_get_order( $order_id ) : null;
$upi_id   = aevana_get_option( 'upi_id', 'aevanastore@okhdfcbank' );
$merchant = aevana_get_option( 'merchant_name', 'Aevana Store' );
$discount = (float) aevana_get_option( 'upi_discount', 30 );
$amount   = $order ? max( 0, (float) $order->get_total() - $discount ) : 420;
$order_ref = $order ? $order->get_order_number() : 'ORD-123456';
$upi_link = sprintf(
	'upi://pay?pa=%s&pn=%s&am=%s&tn=%s',
	rawurlencode( $upi_id ),
	rawurlencode( $merchant ),
	rawurlencode( (string) $amount ),
	rawurlencode( $order_ref )
);
$whatsapp = aevana_get_option( 'whatsapp_number', '919876543210' );
$wa_link  = 'https://wa.me/' . preg_replace( '/\D/', '', $whatsapp ) . '?text=' . rawurlencode( "Hi, I have transferred payment for order {$order_ref}" );
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section ae-upi-payment">
		<div class="ae-upi-card">
			<h1 class="ae-upi-card__title"><? esc_html_e( 'Payment Details', 'aevana' ); ?></h1>
			<div class="ae-upi-card__info">
				<p><strong><? esc_html_e( 'Order ID:', 'aevana' ); ?></strong> <?php echo esc_html( $order_ref ); ?></p>
				<p><strong><? esc_html_e( 'Amount:', 'aevana' ); ?></strong> <span class="ae-gold"><?php echo esc_html( '₹' . number_format( $amount, 0 ) ); ?></span></p>
			</div>

			<div class="ae-upi-qr" id="ae-upi-qr" data-upi-link="<?php echo esc_attr( $upi_link ); ?>"></div>

			<a href="<?php echo esc_url( $upi_link ); ?>" class="ae-btn-primary ae-btn-full ae-mobile-only ae-upi-app-btn"><? esc_html_e( 'Open UPI App', 'aevana' ); ?></a>

			<p class="ae-upi-or"><? esc_html_e( 'OR', 'aevana' ); ?></p>

			<div class="ae-bank-details">
				<h3><? esc_html_e( 'Bank Details', 'aevana' ); ?></h3>
				<?php
				$bank_fields = array(
					__( 'Bank Name', 'aevana' )     => aevana_get_option( 'bank_name', 'HDFC Bank' ),
					__( 'Account Title', 'aevana' ) => aevana_get_option( 'account_title', 'Aevana Store' ),
					__( 'Account Number', 'aevana' ) => aevana_get_option( 'account_number', '1234567890' ),
					__( 'IFSC Code', 'aevana' )     => aevana_get_option( 'ifsc_code', 'HDFC0001234' ),
					__( 'Branch', 'aevana' )        => aevana_get_option( 'branch_name', 'Mumbai' ),
				);
				foreach ( $bank_fields as $label => $value ) :
					?>
					<div class="ae-bank-details__row">
						<span class="ae-bank-details__label"><?php echo esc_html( $label ); ?>:</span>
						<span class="ae-bank-details__value" data-copy="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $value ); ?></span>
						<button type="button" class="ae-copy-btn" data-copy-btn><? esc_html_e( 'Copy', 'aevana' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="ae-whatsapp-note">
				<p><? esc_html_e( 'Please send payment proof via WhatsApp:', 'aevana' ); ?></p>
				<a href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener"><?php echo esc_html( aevana_get_option( 'whatsapp_number', '+91-98765-43210' ) ); ?></a>
			</div>

			<form class="ae-payment-proof-form" data-payment-proof enctype="multipart/form-data">
				<input type="hidden" name="order_id" value="<?php echo esc_attr( $order_id ); ?>" />
				<h3><? esc_html_e( 'Upload Screenshot / Payment Proof', 'aevana' ); ?></h3>
				<div class="ae-dropzone" data-dropzone>
					<p><? esc_html_e( 'Drag and drop your image here or', 'aevana' ); ?> <label for="proof-file" class="ae-link ae-link--gold"><? esc_html_e( 'Browse Files', 'aevana' ); ?></label></p>
					<input type="file" id="proof-file" name="proof" accept="image/*,.pdf" hidden data-proof-input />
					<div class="ae-dropzone__preview" data-proof-preview hidden></div>
				</div>
				<div class="ae-form-row">
					<label for="payment-utr"><? esc_html_e( 'Payment Reference / UTR (Optional)', 'aevana' ); ?></label>
					<input type="text" id="payment-utr" name="utr" maxlength="50" placeholder="<? esc_attr_e( 'Enter UPI Reference or UTR', 'aevana' ); ?>" />
					<small><? esc_html_e( 'UTR helps us verify your payment faster', 'aevana' ); ?></small>
				</div>
				<button type="submit" class="ae-btn-primary ae-btn-full"><? esc_html_e( 'Submit Payment Details', 'aevana' ); ?></button>
				<p class="ae-form-error" data-form-error hidden></p>
			</form>
		</div>
	</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<?php get_footer(); ?>
