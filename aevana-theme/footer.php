	<footer class="ae-footer">
		<div class="ae-footer__grid ae-container">
			<div class="ae-footer__col ae-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ae-footer__logo">Aevana</a>
				<p class="ae-footer__desc"><?php echo esc_html( aevana_get_option( 'brand_description', __( 'Aevana is a luxury fashion brand offering timeless pieces for the design-conscious.', 'aevana' ) ) ); ?></p>
				<div class="ae-footer__social">
					<a href="#" aria-label="Facebook"><?php echo aevana_icon( 'grid' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( aevana_get_option( 'instagram_profile', '#' ) ); ?>" aria-label="Instagram" target="_blank" rel="noopener"><?php echo aevana_icon( 'heart' ); // phpcs:ignore ?></a>
				</div>
			</div>

			<div class="ae-footer__col">
				<h3 class="ae-footer__title"><? esc_html_e( 'Customer Service', 'aevana' ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer-1',
					'container'      => false,
					'menu_class'     => 'ae-footer__links',
					'fallback_cb'    => 'aevana_footer_fallback_1',
				) );
				?>
			</div>

			<div class="ae-footer__col">
				<h3 class="ae-footer__title"><? esc_html_e( 'Company', 'aevana' ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer-2',
					'container'      => false,
					'menu_class'     => 'ae-footer__links',
					'fallback_cb'    => 'aevana_footer_fallback_2',
				) );
				?>
			</div>

			<div class="ae-footer__col ae-footer__newsletter">
				<h3 class="ae-footer__title"><? esc_html_e( 'Newsletter', 'aevana' ); ?></h3>
				<p class="ae-footer__subtitle"><? esc_html_e( 'Subscribe for updates and exclusive offers', 'aevana' ); ?></p>
				<form class="ae-footer__form" data-newsletter-form>
					<input type="email" name="email" placeholder="<? esc_attr_e( 'Enter your email', 'aevana' ); ?>" required aria-label="<? esc_attr_e( 'Email address', 'aevana' ); ?>" />
					<button type="submit" class="ae-btn-primary ae-btn-full"><? esc_html_e( 'Subscribe', 'aevana' ); ?></button>
				</form>
			</div>
		</div>

		<div class="ae-footer__bottom ae-container">
			<p class="ae-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Aevana. <? esc_html_e( 'All rights reserved.', 'aevana' ); ?></p>
			<div class="ae-footer__payments" aria-hidden="true">
				<span>Visa</span><span>MC</span><span>Amex</span><span>UPI</span>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/mobile', 'bottom-nav' ); ?>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
