<?php
/**
 * Template Name: About Us
 *
 * @package Aevana
 */

get_header();
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section ae-page-about">
		<h1 class="ae-page-content__title"><? esc_html_e( 'About Aevana', 'aevana' ); ?></h1>
		<p class="ae-page-content__subtitle"><? esc_html_e( 'Our Story', 'aevana' ); ?></p>

		<section class="ae-about-section">
			<h2><? esc_html_e( 'Our Journey', 'aevana' ); ?></h2>
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="ae-page-content__body"><?php the_content(); ?></div>
			<?php endwhile; ?>
			<?php if ( ! have_posts() || ! get_the_content() ) : ?>
				<p><? esc_html_e( 'Aevana was born from a passion for timeless design and exceptional craftsmanship. We curate collections that celebrate understated luxury — pieces designed to be worn, loved, and passed down.', 'aevana' ); ?></p>
			<?php endif; ?>
		</section>

		<div class="ae-about-grid">
			<div class="ae-about-card">
				<h3><? esc_html_e( 'Our Mission', 'aevana' ); ?></h3>
				<p><? esc_html_e( 'To create thoughtfully designed fashion that empowers self-expression through quality, sustainability, and enduring style.', 'aevana' ); ?></p>
			</div>
			<div class="ae-about-card">
				<h3><? esc_html_e( 'Our Vision', 'aevana' ); ?></h3>
				<p><? esc_html_e( 'To become the destination for design-conscious buyers seeking curated luxury without compromise.', 'aevana' ); ?></p>
			</div>
		</div>

		<section class="ae-about-cta">
			<p><? esc_html_e( 'Ready to explore our collection?', 'aevana' ); ?></p>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ae-btn-primary"><? esc_html_e( 'Shop Now', 'aevana' ); ?></a>
		</section>
	</div>
</main>

<?php get_footer(); ?>
