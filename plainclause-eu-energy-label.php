<?php
/**
 * Plugin Name:       Plainclause EU Energy Label & EPREL Product Sheet for WooCommerce
 * Description:       EU energy label arrow, label image and product information sheet next to the price of energy-labelled WooCommerce products.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Plainclause
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       plainclause-eu-energy-label
 * WC requires at least: 8.0
 * WC tested up to:   11.2
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

define( 'PCEL_VERSION', '1.0.0' );
// Freemius checkout for the optional Pro add-on (Freemius is the seller). Replace the ids once the product exists.
define( 'PCEL_PRO_CHECKOUT', 'https://checkout.freemius.com/plugin/49658/plan/87771/' );
define( 'PCEL_FILE', __FILE__ );
define( 'PCEL_DIR', plugin_dir_path( __FILE__ ) );
define( 'PCEL_URL', plugin_dir_url( __FILE__ ) );

require_once PCEL_DIR . 'includes/class-pcel-plugin.php';

// Declare compatibility with WooCommerce High-Performance Order Storage and the cart/checkout blocks.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action( 'plugins_loaded', array( 'PCEL_Plugin', 'instance' ) );
