<?php
/**
 * Instagram reels section
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! aevana_get_option( 'instagram_enabled', true ) ) {
	return;
}

$title   = aevana_get_option( 'instagram_title', __( 'Follow Us on Instagram', 'aevana' ) );
$profile = aevana_get_option( 'instagram_profile', '' );
$reels   = aevana_get_option( 'instagram_reels', array() );
?>
<section class="ae-section ae-instagram">
	<div class="ae-container">
		<?php if ( $profile ) : ?>
			<h2 class="ae-section__title"><a href="<?php echo esc_url( $profile ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $title ); ?></a></h2>
		<?php else : ?>
			<h2 class="ae-section__title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<div class="ae-instagram__grid">
			<?php
			if ( ! empty( $reels ) ) :
				foreach ( array_slice( $reels, 0, 4 ) as $reel_url ) :
					?>
					<a href="<?php echo esc_url( $reel_url ); ?>" class="ae-instagram__item" target="_blank" rel="noopener">
						<div class="ae-instagram__placeholder">
							<span>Instagram</span>
						</div>
					</a>
					<?php
				endforeach;
			else :
				for ( $i = 0; $i < 4; $i++ ) :
					?>
					<div class="ae-instagram__item">
						<div class="ae-instagram__placeholder"><span>Instagram</span></div>
					</div>
					<?php
				endfor;
			endif;
			?>
			<?php if ( $profile ) : ?>
				<a href="<?php echo esc_url( $profile ); ?>" class="ae-view-all-card ae-view-all-card--square" target="_blank" rel="noopener">
					<span class="ae-view-all-card__icon"><?php echo aevana_icon( 'heart' ); // phpcs:ignore ?></span>
					<span class="ae-view-all-card__text"><? esc_html_e( 'Follow', 'aevana' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
