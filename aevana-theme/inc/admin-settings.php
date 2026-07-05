<?php
/**
 * Admin settings page
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'aevana_admin_menu' );
add_action( 'admin_init', 'aevana_register_settings' );
add_action( 'admin_enqueue_scripts', 'aevana_admin_assets' );

/**
 * Add settings menu.
 */
function aevana_admin_menu() {
	add_options_page(
		__( 'Aevana Theme Settings', 'aevana' ),
		__( 'Aevana', 'aevana' ),
		'manage_options',
		'aevana-settings',
		'aevana_settings_page'
	);
}

/**
 * Register settings.
 */
function aevana_register_settings() {
	register_setting( 'aevana_settings_group', 'aevana_settings', 'aevana_sanitize_settings' );
}

/**
 * Sanitize settings.
 *
 * @param array $input Input.
 * @return array
 */
function aevana_sanitize_settings( $input ) {
	$output = array();
	if ( ! is_array( $input ) ) {
		return $output;
	}

	$output['alert_bar_enabled']    = ! empty( $input['alert_bar_enabled'] );
	$output['alert_bar_interval']   = absint( $input['alert_bar_interval'] ?? 5 );
	$output['hero_banner_enabled']  = ! empty( $input['hero_banner_enabled'] );
	$output['hero_banner_interval'] = absint( $input['hero_banner_interval'] ?? 5 );
	$output['category_enabled']     = ! empty( $input['category_enabled'] );
	$output['category_title']       = sanitize_text_field( $input['category_title'] ?? __( 'Shop by Category', 'aevana' ) );
	$output['category_count']       = absint( $input['category_count'] ?? 3 );
	$output['category_format']      = sanitize_text_field( $input['category_format'] ?? 'large' );
	$output['new_arrivals_enabled'] = ! empty( $input['new_arrivals_enabled'] );
	$output['new_arrivals_title']   = sanitize_text_field( $input['new_arrivals_title'] ?? __( 'New Arrivals', 'aevana' ) );
	$output['new_arrivals_count']   = absint( $input['new_arrivals_count'] ?? 8 );
	$output['festive_enabled']      = ! empty( $input['festive_enabled'] );
	$output['festive_title']        = sanitize_text_field( $input['festive_title'] ?? '' );
	$output['festive_description']  = sanitize_textarea_field( $input['festive_description'] ?? '' );
	$output['festive_cta_text']     = sanitize_text_field( $input['festive_cta_text'] ?? '' );
	$output['festive_cta_link']     = esc_url_raw( $input['festive_cta_link'] ?? '' );
	$output['festive_bg_color']     = sanitize_hex_color( $input['festive_bg_color'] ?? '#f6f4f0' );
	$output['bestsellers_enabled']  = ! empty( $input['bestsellers_enabled'] );
	$output['bestsellers_title']    = sanitize_text_field( $input['bestsellers_title'] ?? __( 'Best Sellers', 'aevana' ) );
	$output['bestsellers_count']    = absint( $input['bestsellers_count'] ?? 8 );
	$output['instagram_enabled']    = ! empty( $input['instagram_enabled'] );
	$output['instagram_title']      = sanitize_text_field( $input['instagram_title'] ?? __( 'Follow Us on Instagram', 'aevana' ) );
	$output['instagram_profile']    = esc_url_raw( $input['instagram_profile'] ?? '' );
	$output['newsletter_title']     = sanitize_text_field( $input['newsletter_title'] ?? __( 'Join Our Newsletter', 'aevana' ) );
	$output['upi_id']               = sanitize_text_field( $input['upi_id'] ?? '' );
	$output['upi_discount']         = floatval( $input['upi_discount'] ?? 30 );
	$output['merchant_name']        = sanitize_text_field( $input['merchant_name'] ?? 'Aevana Store' );
	$output['bank_name']            = sanitize_text_field( $input['bank_name'] ?? '' );
	$output['account_title']        = sanitize_text_field( $input['account_title'] ?? '' );
	$output['account_number']       = sanitize_text_field( $input['account_number'] ?? '' );
	$output['ifsc_code']            = sanitize_text_field( $input['ifsc_code'] ?? '' );
	$output['branch_name']          = sanitize_text_field( $input['branch_name'] ?? '' );
	$output['whatsapp_number']      = sanitize_text_field( $input['whatsapp_number'] ?? '' );
	$output['brand_description']    = sanitize_textarea_field( $input['brand_description'] ?? '' );
	$output['products_per_page']    = absint( $input['products_per_page'] ?? 20 );
	$output['new_product_days']     = absint( $input['new_product_days'] ?? 30 );
	$output['live_viewers_enabled'] = ! empty( $input['live_viewers_enabled'] );

	if ( ! empty( $input['alert_messages'] ) && is_array( $input['alert_messages'] ) ) {
		foreach ( $input['alert_messages'] as $alert ) {
			$output['alert_bar_items'][] = array(
				'message' => sanitize_text_field( $alert['message'] ?? '' ),
				'bg'      => sanitize_hex_color( $alert['bg'] ?? '#f6f4f0' ),
				'color'   => sanitize_hex_color( $alert['color'] ?? '#1c1c1c' ),
			);
		}
	}

	if ( ! empty( $input['hero_banners'] ) && is_array( $input['hero_banners'] ) ) {
		foreach ( $input['hero_banners'] as $banner ) {
			$output['hero_banners'][] = array(
				'image'       => esc_url_raw( $banner['image'] ?? '' ),
				'tagline'     => sanitize_text_field( $banner['tagline'] ?? '' ),
				'title'       => sanitize_text_field( $banner['title'] ?? '' ),
				'description' => sanitize_textarea_field( $banner['description'] ?? '' ),
				'cta_text'    => sanitize_text_field( $banner['cta_text'] ?? '' ),
				'cta_link'    => esc_url_raw( $banner['cta_link'] ?? '' ),
			);
		}
	}

	if ( ! empty( $input['instagram_reels'] ) && is_array( $input['instagram_reels'] ) ) {
		foreach ( $input['instagram_reels'] as $reel ) {
			$output['instagram_reels'][] = esc_url_raw( $reel );
		}
	}

	return $output;
}

/**
 * Admin assets.
 *
 * @param string $hook Hook.
 */
function aevana_admin_assets( $hook ) {
	if ( 'settings_page_aevana-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'aevana-admin', AEVANA_URI . '/assets/css/admin.css', array(), AEVANA_VERSION );
	wp_enqueue_script( 'aevana-admin', AEVANA_URI . '/assets/js/admin.js', array( 'jquery' ), AEVANA_VERSION, true );
}

/**
 * Settings page render.
 */
function aevana_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = get_option( 'aevana_settings', array() );
	?>
	<div class="wrap aevana-admin">
		<h1><? esc_html_e( 'Aevana Theme Settings', 'aevana' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'aevana_settings_group' ); ?>

			<h2><? esc_html_e( 'Alert Bar', 'aevana' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><? esc_html_e( 'Enable Alert Bar', 'aevana' ); ?></th>
					<td><label><input type="checkbox" name="aevana_settings[alert_bar_enabled]" value="1" <?php checked( ! empty( $opts['alert_bar_enabled'] ) ); ?> /> <? esc_html_e( 'Show alert bar', 'aevana' ); ?></label></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Auto-swipe Interval (seconds)', 'aevana' ); ?></th>
					<td><input type="number" name="aevana_settings[alert_bar_interval]" value="<?php echo esc_attr( $opts['alert_bar_interval'] ?? 5 ); ?>" min="2" max="10" /></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Alert Messages', 'aevana' ); ?></th>
					<td>
						<div id="aevana-alerts-repeater">
							<?php
							$alerts = $opts['alert_bar_items'] ?? array( array( 'message' => '', 'bg' => '#f6f4f0', 'color' => '#1c1c1c' ) );
							foreach ( $alerts as $i => $alert ) :
								?>
								<div class="aevana-repeater-row">
									<input type="text" name="aevana_settings[alert_messages][<?php echo esc_attr( $i ); ?>][message]" value="<?php echo esc_attr( $alert['message'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Alert message', 'aevana' ); ?>" class="regular-text" />
									<input type="color" name="aevana_settings[alert_messages][<?php echo esc_attr( $i ); ?>][bg]" value="<?php echo esc_attr( $alert['bg'] ?? '#f6f4f0' ); ?>" />
									<input type="color" name="aevana_settings[alert_messages][<?php echo esc_attr( $i ); ?>][color]" value="<?php echo esc_attr( $alert['color'] ?? '#1c1c1c' ); ?>" />
								</div>
							<?php endforeach; ?>
						</div>
						<button type="button" class="button" id="aevana-add-alert"><? esc_html_e( 'Add Alert', 'aevana' ); ?></button>
					</td>
				</tr>
			</table>

			<h2><? esc_html_e( 'Hero Banner', 'aevana' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><? esc_html_e( 'Enable Hero', 'aevana' ); ?></th>
					<td><label><input type="checkbox" name="aevana_settings[hero_banner_enabled]" value="1" <?php checked( ! empty( $opts['hero_banner_enabled'] ) ); ?> /></label></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Carousel Interval', 'aevana' ); ?></th>
					<td><input type="number" name="aevana_settings[hero_banner_interval]" value="<?php echo esc_attr( $opts['hero_banner_interval'] ?? 5 ); ?>" min="2" max="10" /></td>
				</tr>
			</table>

			<h2><? esc_html_e( 'Homepage Sections', 'aevana' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><? esc_html_e( 'Shop by Category', 'aevana' ); ?></th>
					<td>
						<label><input type="checkbox" name="aevana_settings[category_enabled]" value="1" <?php checked( ! empty( $opts['category_enabled'] ) ); ?> /> <? esc_html_e( 'Enable', 'aevana' ); ?></label><br>
						<input type="text" name="aevana_settings[category_title]" value="<?php echo esc_attr( $opts['category_title'] ?? __( 'Shop by Category', 'aevana' ) ); ?>" placeholder="<? esc_attr_e( 'Section title', 'aevana' ); ?>" /><br>
						<select name="aevana_settings[category_format]">
							<option value="large" <?php selected( $opts['category_format'] ?? 'large', 'large' ); ?>><? esc_html_e( 'Large Card', 'aevana' ); ?></option>
							<option value="circular" <?php selected( $opts['category_format'] ?? '', 'circular' ); ?>><? esc_html_e( 'Circular Icon', 'aevana' ); ?></option>
							<option value="simple" <?php selected( $opts['category_format'] ?? '', 'simple' ); ?>><? esc_html_e( 'Simple Image Card', 'aevana' ); ?></option>
						</select>
						<input type="number" name="aevana_settings[category_count]" value="<?php echo esc_attr( $opts['category_count'] ?? 3 ); ?>" min="2" max="6" />
					</td>
				</tr>
				<tr>
					<th><? esc_html_e( 'New Arrivals', 'aevana' ); ?></th>
					<td>
						<label><input type="checkbox" name="aevana_settings[new_arrivals_enabled]" value="1" <?php checked( ! empty( $opts['new_arrivals_enabled'] ) ); ?> /></label>
						<input type="text" name="aevana_settings[new_arrivals_title]" value="<?php echo esc_attr( $opts['new_arrivals_title'] ?? __( 'New Arrivals', 'aevana' ) ); ?>" />
						<input type="number" name="aevana_settings[new_arrivals_count]" value="<?php echo esc_attr( $opts['new_arrivals_count'] ?? 8 ); ?>" min="4" max="16" />
					</td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Best Sellers', 'aevana' ); ?></th>
					<td>
						<label><input type="checkbox" name="aevana_settings[bestsellers_enabled]" value="1" <?php checked( ! empty( $opts['bestsellers_enabled'] ) ); ?> /></label>
						<input type="text" name="aevana_settings[bestsellers_title]" value="<?php echo esc_attr( $opts['bestsellers_title'] ?? __( 'Best Sellers', 'aevana' ) ); ?>" />
						<input type="number" name="aevana_settings[bestsellers_count]" value="<?php echo esc_attr( $opts['bestsellers_count'] ?? 8 ); ?>" min="4" max="16" />
					</td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Festive Banner', 'aevana' ); ?></th>
					<td>
						<label><input type="checkbox" name="aevana_settings[festive_enabled]" value="1" <?php checked( ! empty( $opts['festive_enabled'] ) ); ?> /></label><br>
						<input type="text" name="aevana_settings[festive_title]" value="<?php echo esc_attr( $opts['festive_title'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Title', 'aevana' ); ?>" class="regular-text" /><br>
						<textarea name="aevana_settings[festive_description]" rows="3" class="large-text"><?php echo esc_textarea( $opts['festive_description'] ?? '' ); ?></textarea><br>
						<input type="text" name="aevana_settings[festive_cta_text]" value="<?php echo esc_attr( $opts['festive_cta_text'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'CTA Text', 'aevana' ); ?>" />
						<input type="url" name="aevana_settings[festive_cta_link]" value="<?php echo esc_url( $opts['festive_cta_link'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'CTA Link', 'aevana' ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Instagram', 'aevana' ); ?></th>
					<td>
						<label><input type="checkbox" name="aevana_settings[instagram_enabled]" value="1" <?php checked( ! empty( $opts['instagram_enabled'] ) ); ?> /></label>
						<input type="url" name="aevana_settings[instagram_profile]" value="<?php echo esc_url( $opts['instagram_profile'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Instagram profile URL', 'aevana' ); ?>" class="regular-text" />
					</td>
				</tr>
			</table>

			<h2><? esc_html_e( 'Payment Settings', 'aevana' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><? esc_html_e( 'UPI ID', 'aevana' ); ?></th>
					<td><input type="text" name="aevana_settings[upi_id]" value="<?php echo esc_attr( $opts['upi_id'] ?? '' ); ?>" class="regular-text" placeholder="store@okhdfcbank" /></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'UPI Discount (₹)', 'aevana' ); ?></th>
					<td><input type="number" name="aevana_settings[upi_discount]" value="<?php echo esc_attr( $opts['upi_discount'] ?? 30 ); ?>" /></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Merchant Name', 'aevana' ); ?></th>
					<td><input type="text" name="aevana_settings[merchant_name]" value="<?php echo esc_attr( $opts['merchant_name'] ?? 'Aevana Store' ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Bank Details', 'aevana' ); ?></th>
					<td>
						<input type="text" name="aevana_settings[bank_name]" value="<?php echo esc_attr( $opts['bank_name'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Bank Name', 'aevana' ); ?>" class="regular-text" /><br>
						<input type="text" name="aevana_settings[account_title]" value="<?php echo esc_attr( $opts['account_title'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Account Title', 'aevana' ); ?>" class="regular-text" /><br>
						<input type="text" name="aevana_settings[account_number]" value="<?php echo esc_attr( $opts['account_number'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Account Number', 'aevana' ); ?>" class="regular-text" /><br>
						<input type="text" name="aevana_settings[ifsc_code]" value="<?php echo esc_attr( $opts['ifsc_code'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'IFSC Code', 'aevana' ); ?>" /><br>
						<input type="text" name="aevana_settings[branch_name]" value="<?php echo esc_attr( $opts['branch_name'] ?? '' ); ?>" placeholder="<? esc_attr_e( 'Branch', 'aevana' ); ?>" />
					</td>
				</tr>
				<tr>
					<th><? esc_html_e( 'WhatsApp Number', 'aevana' ); ?></th>
					<td><input type="text" name="aevana_settings[whatsapp_number]" value="<?php echo esc_attr( $opts['whatsapp_number'] ?? '' ); ?>" placeholder="+919876543210" /></td>
				</tr>
			</table>

			<h2><? esc_html_e( 'General', 'aevana' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><? esc_html_e( 'Brand Description', 'aevana' ); ?></th>
					<td><textarea name="aevana_settings[brand_description]" rows="4" class="large-text"><?php echo esc_textarea( $opts['brand_description'] ?? __( 'Aevana is a luxury fashion brand offering timeless pieces for the design-conscious.', 'aevana' ) ); ?></textarea></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Products Per Page (Infinite Scroll)', 'aevana' ); ?></th>
					<td><input type="number" name="aevana_settings[products_per_page]" value="<?php echo esc_attr( $opts['products_per_page'] ?? 20 ); ?>" min="8" max="40" /></td>
				</tr>
				<tr>
					<th><? esc_html_e( 'Live Viewers (Product Page)', 'aevana' ); ?></th>
					<td><label><input type="checkbox" name="aevana_settings[live_viewers_enabled]" value="1" <?php checked( ! empty( $opts['live_viewers_enabled'] ) ); ?> /> <? esc_html_e( 'Show live viewer count', 'aevana' ); ?></label></td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
