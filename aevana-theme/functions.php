<?php
/**
 * Aevana Theme Functions
 *
 * @package Aevana
 */

defined( 'ABSPATH' ) || exit;

define( 'AEVANA_VERSION', '1.0.0' );
define( 'AEVANA_DIR', get_template_directory() );
define( 'AEVANA_URI', get_template_directory_uri() );

require_once AEVANA_DIR . '/inc/helpers.php';
require_once AEVANA_DIR . '/inc/theme-setup.php';
require_once AEVANA_DIR . '/inc/admin-settings.php';
require_once AEVANA_DIR . '/inc/woocommerce-support.php';
require_once AEVANA_DIR . '/inc/wishlist.php';
require_once AEVANA_DIR . '/inc/ajax-handlers.php';
