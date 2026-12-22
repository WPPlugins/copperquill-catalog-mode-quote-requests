<?php
/**
 * Plugin Name:       Copperquill Catalog Mode & Quote Requests for WooCommerce
 * Plugin URI:        https://wordpress.org/plugins/copperquill-catalog-mode-quote-requests/
 * Description:       Catalog mode for WooCommerce: hides add-to-cart and prices, closes cart and checkout, and adds a request-a-quote form to product pages.
 * Version:           0.1.4
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Copperquill
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       copperquill-catalog-mode-quote-requests
 *
 * @package CatalogModeQuoteRequests
 */

defined( 'ABSPATH' ) || exit;

define( 'MCQUOTE_VERSION', '0.1.4' );
define( 'MCQUOTE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MCQUOTE_URL', plugin_dir_url( __FILE__ ) );

require_once MCQUOTE_DIR . 'includes/class-mcquote-settings.php';
require_once MCQUOTE_DIR . 'includes/class-mcquote-catalog.php';
require_once MCQUOTE_DIR . 'includes/class-mcquote-quote.php';

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		MCQUOTE_Settings::init();
		MCQUOTE_Catalog::init();
		MCQUOTE_Quote::init();
	}
);
