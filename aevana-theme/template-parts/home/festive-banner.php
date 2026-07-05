<?php
/**
 * Festive / informative banner
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! aevana_get_option( 'festive_enabled', false ) ) {
	return;
}

$title = aevana_get_option( 'festive_title', '' );
$desc  = aevana_get_option( 'festive_description', '' );
$cta   = aevana_get_option( 'festive_cta_text', '' );
$link  = aevana_get_option( 'festive_cta_link', '' );
$bg    = aevana_get_option( 'festive_bg_color', '#f6f4f0' );

if ( ! $title ) {
	return;
}
?>
<section class="ae-festive-banner" style="background-color: <?php echo esc_attr( $bg ); ?>">
	<div class="ae-festive-banner__overlay"></div>
	<div class="ae-container ae-festive-banner__content">
		<h2 class="ae-section__title ae-festive-banner__title"><?php echo esc_html( $title ); ?></h2>
		<?php if ( $desc ) : ?>
			<p class="ae-festive-banner__desc"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
		<?php if ( $cta && $link ) : ?>
			<a href="<?php echo esc_url( $link ); ?>" class="ae-btn-primary"><?php echo esc_html( $cta ); ?></a>
		<?php endif; ?>
	</div>
</section>
