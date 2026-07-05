<?php
/**
 * Shop by category section
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

if ( ! aevana_get_option( 'category_enabled', true ) ) {
	return;
}

$title  = aevana_get_option( 'category_title', __( 'Shop by Category', 'aevana' ) );
$count  = (int) aevana_get_option( 'category_count', 3 );
$format = aevana_get_option( 'category_format', 'large' );
$terms  = aevana_get_featured_categories( $count );

if ( empty( $terms ) ) {
	return;
}
?>
<section class="ae-section ae-categories ae-categories--<?php echo esc_attr( $format ); ?>">
	<div class="ae-container">
		<h2 class="ae-section__title"><?php echo esc_html( $title ); ?></h2>
		<div class="ae-categories__grid">
			<?php foreach ( $terms as $term ) :
				$link  = get_term_link( $term );
				$thumb = get_term_meta( $term->term_id, 'thumbnail_id', true );
				$img   = $thumb ? wp_get_attachment_image_url( $thumb, 'aevana-category' ) : wc_placeholder_img_src();
				?>
				<a href="<?php echo esc_url( $link ); ?>" class="ae-category-card ae-category-card--<?php echo esc_attr( $format ); ?>" style="--cat-bg: url(<?php echo esc_url( $img ); ?>)">
					<div class="ae-category-card__overlay"></div>
					<div class="ae-category-card__content">
						<h3 class="ae-category-card__name"><?php echo esc_html( $term->name ); ?></h3>
						<span class="ae-category-card__count"><?php echo esc_html( sprintf( _n( '%d item', '%d items', $term->count, 'aevana' ), $term->count ) ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
