<?php
/**
 * "Energy label" tab in the product data box.
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product panel.
 */
class PCEL_Product {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'panel' ) );
		add_action( 'woocommerce_process_product_meta', array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Adds the tab.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function tab( $tabs ) {
		$tabs['pcel'] = array(
			'label'    => __( 'Energy label', 'plainclause-eu-energy-label' ),
			'target'   => 'pcel_panel',
			'class'    => array(),
			'priority' => 75,
		);
		return $tabs;
	}

	/**
	 * Media picker script and styles (files, not echoed tags).
	 *
	 * @param string $hook Admin page hook.
	 */
	public static function assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'product' !== get_post_type() ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'pcel-admin', PCEL_URL . 'assets/css/pcel-admin.css', array(), PCEL_VERSION );
		wp_enqueue_script( 'pcel-admin', PCEL_URL . 'assets/js/pcel-admin.js', array( 'jquery' ), PCEL_VERSION, true );
		wp_localize_script(
			'pcel-admin',
			'pcelAdmin',
			array(
				'chooseImage' => __( 'Choose the energy label image', 'plainclause-eu-energy-label' ),
				'chooseSheet' => __( 'Choose the product information sheet', 'plainclause-eu-energy-label' ),
				'use'         => __( 'Use this file', 'plainclause-eu-energy-label' ),
			)
		);
	}

	/**
	 * Renders one media field.
	 *
	 * @param string $key   Field name.
	 * @param string $label Label.
	 * @param int    $id    Attachment ID.
	 * @param string $type  image or application.
	 */
	private static function media_field( $key, $label, $id, $type ) {
		$url = $id ? wp_get_attachment_url( $id ) : '';
		echo '<p class="form-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
		echo '<input type="hidden" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( (string) $id ) . '"> ';
		echo '<span class="pcel-file" data-for="' . esc_attr( $key ) . '">' . ( $url ? esc_html( wp_basename( $url ) ) : '' ) . '</span> ';
		echo '<button type="button" class="button pcel-pick" data-target="' . esc_attr( $key ) . '" data-type="' . esc_attr( $type ) . '">' . esc_html__( 'Choose from media library', 'plainclause-eu-energy-label' ) . '</button> ';
		echo '<button type="button" class="button-link pcel-clear" data-target="' . esc_attr( $key ) . '">' . esc_html__( 'Remove', 'plainclause-eu-energy-label' ) . '</button></p>';
	}

	/**
	 * Renders the panel.
	 */
	public static function panel() {
		global $post;
		$id    = $post ? (int) $post->ID : 0;
		$class = (string) get_post_meta( $id, PCEL_Data::CLASS_KEY, true );
		$scale = (string) get_post_meta( $id, PCEL_Data::SCALE_KEY, true );
		$scale = '' === $scale ? 'a-g' : $scale;

		echo '<div id="pcel_panel" class="panel woocommerce_options_panel hidden">';
		wp_nonce_field( 'pcel_save_product', 'pcel_nonce' );
		echo '<p class="form-field"><span class="description">' . esc_html__( 'Fill this in for products that carry an EU energy label. Take the class, the label and the information sheet from the supplier or from the EPREL database.', 'plainclause-eu-energy-label' ) . '</span></p>';

		echo '<p class="form-field"><label for="pcel_scale">' . esc_html__( 'Scale', 'plainclause-eu-energy-label' ) . '</label><select id="pcel_scale" name="pcel_scale">';
		foreach ( PCEL_Data::scale_labels() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $scale, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></p>';

		// All classes of every scale, filtered by the chosen scale in the browser; the server re-checks on save.
		echo '<p class="form-field"><label for="pcel_class">' . esc_html__( 'Energy class', 'plainclause-eu-energy-label' ) . '</label><select id="pcel_class" name="pcel_class"><option value="">' . esc_html__( 'No energy label', 'plainclause-eu-energy-label' ) . '</option>';
		foreach ( array( 'A+++', 'A++', 'A+', 'A', 'B', 'C', 'D', 'E', 'F', 'G' ) as $c ) {
			echo '<option value="' . esc_attr( $c ) . '"' . selected( $class, $c, false ) . '>' . esc_html( $c ) . '</option>';
		}
		echo '</select> <span class="description">' . esc_html__( 'The class must exist on the chosen scale.', 'plainclause-eu-energy-label' ) . '</span></p>';

		self::media_field( 'pcel_image_id', __( 'Label image', 'plainclause-eu-energy-label' ), (int) get_post_meta( $id, PCEL_Data::IMAGE_KEY, true ), 'image' );
		self::media_field( 'pcel_sheet_id', __( 'Product information sheet (PDF)', 'plainclause-eu-energy-label' ), (int) get_post_meta( $id, PCEL_Data::SHEET_ID, true ), 'application' );
		woocommerce_wp_text_input(
			array(
				'id'          => 'pcel_sheet_url',
				'label'       => __( 'or sheet URL', 'plainclause-eu-energy-label' ),
				'description' => __( 'Used if no PDF is chosen above.', 'plainclause-eu-energy-label' ),
				'desc_tip'    => true,
				'type'        => 'url',
				'value'       => (string) get_post_meta( $id, PCEL_Data::SHEET_URL, true ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => 'pcel_eprel',
				'label'       => __( 'EPREL registration number', 'plainclause-eu-energy-label' ),
				'description' => __( 'Digits only. Adds a link to the public EPREL page; nothing is fetched from EPREL.', 'plainclause-eu-energy-label' ),
				'desc_tip'    => true,
				'value'       => (string) get_post_meta( $id, PCEL_Data::EPREL_KEY, true ),
			)
		);
		echo '</div>';
	}

	/**
	 * Saves the panel.
	 *
	 * @param int $post_id Product ID.
	 */
	public static function save( $post_id ) {
		if ( ! isset( $_POST['pcel_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pcel_nonce'] ) ), 'pcel_save_product' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// A class that does not exist on the chosen scale is ignored; the previous values stay.
		PCEL_Data::save(
			$post_id,
			array(
				'class'     => sanitize_text_field( wp_unslash( $_POST['pcel_class'] ?? '' ) ),
				'scale'     => sanitize_key( wp_unslash( $_POST['pcel_scale'] ?? 'a-g' ) ),
				'image_id'  => absint( $_POST['pcel_image_id'] ?? 0 ),
				'sheet_id'  => absint( $_POST['pcel_sheet_id'] ?? 0 ),
				'sheet_url' => esc_url_raw( wp_unslash( $_POST['pcel_sheet_url'] ?? '' ) ),
				'eprel'     => sanitize_text_field( wp_unslash( $_POST['pcel_eprel'] ?? '' ) ),
			)
		);
	}
}
