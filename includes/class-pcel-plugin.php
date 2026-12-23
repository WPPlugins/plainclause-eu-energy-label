<?php
/**
 * Bootstrap.
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the plugin once WooCommerce is available.
 */
class PCEL_Plugin {

	/**
	 * Instance.
	 *
	 * @var PCEL_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns the instance.
	 *
	 * @return PCEL_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		if ( is_admin() ) {
			require_once PCEL_DIR . 'includes/class-pcel-admin.php';
			PCEL_Admin::init();
		}
		require_once PCEL_DIR . 'includes/class-pcel-data.php';
		require_once PCEL_DIR . 'includes/class-pcel-display.php';
		PCEL_Display::init();
		if ( is_admin() ) {
			require_once PCEL_DIR . 'includes/class-pcel-product.php';
			PCEL_Product::init();
		}
	}
}
