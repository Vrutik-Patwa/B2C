<?php
/**
 * Template Name: Contact
 *
 * @package Aevana
 */

get_header();
?>

<main id="main-content" class="ae-main">
	<div class="ae-container ae-section ae-contact-layout">
		<div class="ae-contact-form-wrap">
			<h1 class="ae-page-content__title"><? esc_html_e( 'Get in Touch', 'aevana' ); ?></h1>
			<form class="ae-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'aevana_contact', 'aevana_contact_nonce' ); ?>
				<input type="hidden" name="action" value="aevana_contact" />
				<div class="ae-form-row">
					<label for="contact-name"><? esc_html_e( 'Name', 'aevana' ); ?> *</label>
					<input type="text" id="contact-name" name="name" required />
				</div>
				<div class="ae-form-row">
					<label for="contact-email"><? esc_html_e( 'Email', 'aevana' ); ?> *</label>
					<input type="email" id="contact-email" name="email" required />
				</div>
				<div class="ae-form-row">
					<label for="contact-subject"><? esc_html_e( 'Subject', 'aevana' ); ?> *</label>
					<input type="text" id="contact-subject" name="subject" required />
				</div>
				<div class="ae-form-row">
					<label for="contact-message"><? esc_html_e( 'Message', 'aevana' ); ?> *</label>
					<textarea id="contact-message" name="message" rows="6" required minlength="50"></textarea>
				</div>
				<button type="submit" class="ae-btn-primary ae-btn-full"><? esc_html_e( 'Send Message', 'aevana' ); ?></button>
			</form>
		</div>
		<aside class="ae-contact-info">
			<h2><? esc_html_e( 'Contact Information', 'aevana' ); ?></h2>
			<p><a href="mailto:hello@aevana.com">hello@aevana.com</a></p>
			<p><a href="tel:+919876543210">+91-98765-43210</a></p>
			<p><? esc_html_e( '123, Fashion Street, Mumbai, MH 400001', 'aevana' ); ?></p>
			<p class="ae-muted"><? esc_html_e( 'Mon–Fri: 10 AM – 6 PM IST', 'aevana' ); ?></p>
		</aside>
	</div>
</main>

<?php get_footer(); ?>
