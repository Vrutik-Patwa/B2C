<?php
/**
 * Hero banner section
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! aevana_get_option( 'hero_banner_enabled', true ) ) {
	return;
}

$banners  = aevana_get_hero_banners();
$interval = (int) aevana_get_option( 'hero_banner_interval', 5 );
$multiple = count( $banners ) > 1;
?>
<section class="ae-hero" aria-label="<? esc_attr_e( 'Hero banner', 'aevana' ); ?>">
	<div class="swiper ae-hero__swiper" data-hero-swiper data-interval="<?php echo esc_attr( $interval ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $banners as $banner ) :
				$bg_style = ! empty( $banner['image'] ) ? 'background-image:url(' . esc_url( $banner['image'] ) . ')' : '';
				?>
				<div class="swiper-slide ae-hero__slide" style="<?php echo esc_attr( $bg_style ); ?>">
					<div class="ae-hero__overlay"></div>
					<div class="ae-hero__content ae-container">
						<?php if ( ! empty( $banner['tagline'] ) ) : ?>
							<p class="ae-hero__tagline"><?php echo esc_html( $banner['tagline'] ); ?></p>
						<?php endif; ?>
						<h1 class="ae-hero__title"><?php echo esc_html( $banner['title'] ); ?></h1>
						<?php if ( ! empty( $banner['description'] ) ) : ?>
							<p class="ae-hero__desc"><?php echo esc_html( $banner['description'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $banner['cta_text'] ) && ! empty( $banner['cta_link'] ) ) : ?>
							<a href="<?php echo esc_url( $banner['cta_link'] ); ?>" class="ae-btn-primary"><?php echo esc_html( $banner['cta_text'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $multiple ) : ?>
			<button type="button" class="ae-hero__arrow ae-hero__arrow--prev" aria-label="<? esc_attr_e( 'Previous slide', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-left' ); // phpcs:ignore ?></button>
			<button type="button" class="ae-hero__arrow ae-hero__arrow--next" aria-label="<? esc_attr_e( 'Next slide', 'aevana' ); ?>"><?php echo aevana_icon( 'chevron-right' ); // phpcs:ignore ?></button>
			<div class="ae-hero__dots swiper-pagination"></div>
		<?php endif; ?>
	</div>
</section>
