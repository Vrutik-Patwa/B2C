<?php
/**
 * Template Name: Content Page
 * Description: Generic content page for Shipping, Returns, Size Guide, Terms, Privacy
 *
 * @package Aevana
 */

get_header();
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section" style="max-width:900px">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1 class="ae-page-content__title"><?php the_title(); ?></h1>
			<div class="ae-page-content__body"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
