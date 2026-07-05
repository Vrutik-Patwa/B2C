<?php
/**
 * Front page template
 *
 * @package Aevana
 */

get_header();
?>

<main id="main-content" class="ae-main ae-home">
	<?php
	get_template_part( 'template-parts/home/hero', 'banner' );
	get_template_part( 'template-parts/home/shop-by', 'category' );
	get_template_part( 'template-parts/home/product-grid', 'section', array( 'type' => 'new-arrivals' ) );
	get_template_part( 'template-parts/home/festive', 'banner' );
	get_template_part( 'template-parts/home/product-grid', 'section', array( 'type' => 'best-sellers' ) );
	get_template_part( 'template-parts/home/instagram', 'section' );
	get_template_part( 'template-parts/home/newsletter', 'section' );
	?>
</main>

<?php
get_footer();
