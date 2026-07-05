<?php
/**
 * Alert bar
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! aevana_get_option( 'alert_bar_enabled', true ) ) {
	return;
}

$alerts   = aevana_get_alerts();
$interval = (int) aevana_get_option( 'alert_bar_interval', 5 );
$multiple = count( $alerts ) > 1;
?>
<div class="ae-alert-bar" id="ae-alert-bar" data-alert-bar data-interval="<?php echo esc_attr( $interval ); ?>" role="region" aria-label="<? esc_attr_e( 'Announcements', 'aevana' ); ?>">
	<div class="ae-alert-bar__inner">
		<?php if ( $multiple ) : ?>
			<button type="button" class="ae-alert-bar__arrow ae-alert-bar__arrow--prev" aria-label="<? esc_attr_e( 'Previous alert', 'aevana' ); ?>" data-alert-prev>
				<?php echo aevana_icon( 'chevron-left' ); // phpcs:ignore ?>
			</button>
		<?php endif; ?>

		<div class="ae-alert-bar__track" data-alert-track>
			<?php foreach ( $alerts as $i => $alert ) : ?>
				<div class="ae-alert-bar__slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
					data-alert-slide
					style="--alert-bg: <?php echo esc_attr( $alert['bg'] ?? '#f6f4f0' ); ?>; --alert-color: <?php echo esc_attr( $alert['color'] ?? '#1c1c1c' ); ?>;">
					<p class="ae-alert-bar__message"><?php echo esc_html( $alert['message'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $multiple ) : ?>
			<button type="button" class="ae-alert-bar__arrow ae-alert-bar__arrow--next" aria-label="<? esc_attr_e( 'Next alert', 'aevana' ); ?>" data-alert-next>
				<?php echo aevana_icon( 'chevron-right' ); // phpcs:ignore ?>
			</button>
			<div class="ae-alert-bar__dots" data-alert-dots aria-hidden="true">
				<?php foreach ( $alerts as $i => $alert ) : ?>
					<button type="button" class="ae-alert-bar__dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-alert-dot="<?php echo esc_attr( $i ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<button type="button" class="ae-alert-bar__close" aria-label="<? esc_attr_e( 'Close alert', 'aevana' ); ?>" data-alert-close>
			<?php echo aevana_icon( 'close' ); // phpcs:ignore ?>
		</button>
	</div>
</div>
