<?php
/**
 * Generic page template
 *
 * @package Aevana
 */

get_header();
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'ae-page-content' ); ?>>
				<h1 class="ae-page-content__title"><?php the_title(); ?></h1>
				<div class="ae-page-content__body"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
