<?php
/**
 * Admin page under WooCommerce, plus the Plugins-screen links (Settings, Get Pro, Rate).
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin page.
 */
class PCEL_Admin {

	const PAGE = 'pcel';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 55 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_css' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( PCEL_FILE ), array( __CLASS__, 'action_links' ) );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_meta' ), 10, 2 );
		add_action( 'admin_post_pcel_save', array( __CLASS__, 'handle_save' ) );
	}

	/**
	 * Page URL.
	 *
	 * @return string
	 */
	public static function url() {
		return add_query_arg( array( 'page' => self::PAGE ), admin_url( 'admin.php' ) );
	}

	/**
	 * Registers the page.
	 */
	public static function menu() {
		add_submenu_page(
			'woocommerce',
			__( 'EU Energy Label', 'plainclause-eu-energy-label' ),
			__( 'EU Energy Label', 'plainclause-eu-energy-label' ),
			'manage_woocommerce',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Settings and Get Pro links on the Plugins screen (Get Pro is hidden once Pro has an active licence).
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'plainclause-eu-energy-label' ) . '</a>' );
		if ( ! ( function_exists( 'pcel_pro_is_active' ) && pcel_pro_is_active() ) ) {
			$links[] = '<a href="' . esc_url( PCEL_PRO_CHECKOUT ) . '" target="_blank" rel="noopener">' . esc_html__( 'Get Pro', 'plainclause-eu-energy-label' ) . '</a>';
		}
		return $links;
	}

	/**
	 * Rate link under the plugin description on the Plugins screen.
	 *
	 * @param array  $meta Row meta links.
	 * @param string $file Plugin file.
	 * @return array
	 */
	public static function row_meta( $meta, $file ) {
		if ( plugin_basename( PCEL_FILE ) === $file ) {
			$meta[] = '<a href="https://wordpress.org/support/plugin/plainclause-eu-energy-label/reviews/#new-post" target="_blank" rel="noopener">' . esc_html__( 'Rate this plugin', 'plainclause-eu-energy-label' ) . '</a>';
		}
		return $meta;
	}

	/**
	 * Admin stylesheet as a file; dynamic rules go through wp_add_inline_style (never echo style or script tags).
	 *
	 * @param string $hook Admin page hook.
	 */
	public static function admin_css( $hook ) {
		if ( 'woocommerce_page_' . self::PAGE !== $hook ) {
			return;
		}
		wp_enqueue_style( 'pcel-admin', PCEL_URL . 'assets/css/pcel-admin.css', array(), PCEL_VERSION );
	}

	/**
	 * Saves the settings.
	 */
	public static function handle_save() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'plainclause-eu-energy-label' ), 403 );
		}
		check_admin_referer( 'pcel_save' );
		$size = sanitize_key( wp_unslash( $_POST['pcel_size'] ?? 'medium' ) );
		update_option( 'pcel_size', in_array( $size, array( 'small', 'medium', 'large' ), true ) ? $size : 'medium' );
		update_option( 'pcel_direction', 'right' === sanitize_key( wp_unslash( $_POST['pcel_direction'] ?? '' ) ) ? 'right' : 'left' );
		update_option( 'pcel_loops', empty( $_POST['pcel_loops'] ) ? 'no' : 'yes' );
		update_option( 'pcel_sheet_text', sanitize_text_field( wp_unslash( $_POST['pcel_sheet_text'] ?? '' ) ) );
		update_option( 'pcel_delete_data', empty( $_POST['pcel_delete_data'] ) ? 'no' : 'yes' );
		wp_safe_redirect( add_query_arg( 'pcel_saved', '1', self::url() ) );
		exit;
	}

	/**
	 * One-line pointer to the optional Pro add-on (hidden once Pro has an active licence).
	 */
	private static function pro_hint() {
		if ( function_exists( 'pcel_pro_is_active' ) && pcel_pro_is_active() ) {
			return;
		}
		echo '<p class="pcel-pro-hint"><a href="' . esc_url( PCEL_PRO_CHECKOUT ) . '" target="_blank" rel="noopener">' . esc_html__( 'Optional Pro add-on: CSV import and export by SKU, bulk edit, shortcode and block, Google Shopping feed fields and JSON-LD.', 'plainclause-eu-energy-label' ) . '</a></p>';
	}

	/**
	 * Renders the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'plainclause-eu-energy-label' ), 403 );
		}
		$s = PCEL_Data::settings();
		echo '<div class="wrap pcel-wrap"><h1>' . esc_html__( 'EU Energy Label', 'plainclause-eu-energy-label' ) . '</h1>';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only flag after redirect.
		if ( isset( $_GET['pcel_saved'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'plainclause-eu-energy-label' ) . '</p></div>';
		}
		echo '<p>' . esc_html__( 'Add the energy class, label image, information sheet and EPREL number to a product under Product data > Energy label. The arrow then shows next to the price.', 'plainclause-eu-energy-label' ) . '</p>';
		echo '<p>' . wp_kses(
			sprintf(
				/* translators: %s: link to the EU regulation. */
				__( 'The display follows the online display rules for the energy label (see %s). This plugin is a tool, not legal advice: check the rules for your product group.', 'plainclause-eu-energy-label' ),
				'<a href="https://eur-lex.europa.eu/eli/reg/2017/1369/oj" target="_blank" rel="noopener">' . esc_html__( 'Regulation (EU) 2017/1369', 'plainclause-eu-energy-label' ) . '</a>'
			),
			array(
				'a' => array(
					'href'   => array(),
					'target' => array(),
					'rel'    => array(),
				),
			)
		) . '</p>';
		self::pro_hint();
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'pcel_save' );
		echo '<input type="hidden" name="action" value="pcel_save"><table class="form-table" role="presentation">';
		echo '<tr><th><label for="pcel_size">' . esc_html__( 'Arrow size', 'plainclause-eu-energy-label' ) . '</label></th><td><select id="pcel_size" name="pcel_size">';
		foreach ( array(
			'small'  => __( 'Small', 'plainclause-eu-energy-label' ),
			'medium' => __( 'Medium', 'plainclause-eu-energy-label' ),
			'large'  => __( 'Large', 'plainclause-eu-energy-label' ),
		) as $k => $label ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $s['size'], $k, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select><p class="description">' . esc_html__( 'The rules ask for an arrow that is clearly visible and legible, with the class letter about as large as the price.', 'plainclause-eu-energy-label' ) . '</p></td></tr>';
		echo '<tr><th><label for="pcel_direction">' . esc_html__( 'Arrow points', 'plainclause-eu-energy-label' ) . '</label></th><td><select id="pcel_direction" name="pcel_direction"><option value="left"' . selected( $s['direction'], 'left', false ) . '>' . esc_html__( 'Left', 'plainclause-eu-energy-label' ) . '</option><option value="right"' . selected( $s['direction'], 'right', false ) . '>' . esc_html__( 'Right', 'plainclause-eu-energy-label' ) . '</option></select></td></tr>';
		echo '<tr><th>' . esc_html__( 'Shop and category pages', 'plainclause-eu-energy-label' ) . '</th><td><label><input type="checkbox" name="pcel_loops" value="1"' . checked( 'yes', $s['loops'], false ) . '> ' . esc_html__( 'Show the arrow next to the price in product lists', 'plainclause-eu-energy-label' ) . '</label></td></tr>';
		echo '<tr><th><label for="pcel_sheet_text">' . esc_html__( 'Information sheet link text', 'plainclause-eu-energy-label' ) . '</label></th><td><input type="text" class="regular-text" id="pcel_sheet_text" name="pcel_sheet_text" value="' . esc_attr( (string) get_option( 'pcel_sheet_text', '' ) ) . '" placeholder="' . esc_attr__( 'Product information sheet', 'plainclause-eu-energy-label' ) . '"><p class="description">' . esc_html__( 'The rules ask for a link that clearly says "Product information sheet" (translate it for your shop language).', 'plainclause-eu-energy-label' ) . '</p></td></tr>';
		echo '<tr><th>' . esc_html__( 'Data', 'plainclause-eu-energy-label' ) . '</th><td><label><input type="checkbox" name="pcel_delete_data" value="1"' . checked( 'yes', get_option( 'pcel_delete_data', 'no' ), false ) . '> ' . esc_html__( 'Delete this plugin\'s settings when the plugin is deleted (product label data is kept).', 'plainclause-eu-energy-label' ) . '</label></td></tr>';
		echo '</table>';
		submit_button( __( 'Save settings', 'plainclause-eu-energy-label' ) );
		echo '</form>';
		echo '</div>';
	}
}
