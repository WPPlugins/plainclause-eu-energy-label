<?php
/**
 * Label data: scales, colours, per-product storage, settings and the public EPREL link.
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Data helpers.
 */
class PCEL_Data {

	const CLASS_KEY = '_pcel_class';
	const SCALE_KEY = '_pcel_scale';
	const IMAGE_KEY = '_pcel_image_id';
	const SHEET_ID  = '_pcel_sheet_id';
	const SHEET_URL = '_pcel_sheet_url';
	const EPREL_KEY = '_pcel_eprel';

	/**
	 * Classes per scale, best to worst. Every scale has seven steps, so a class gets the colour of its position
	 * (dark green to red), as on the EU label. A-G is the scale of the current delegated acts; the others are
	 * the older scales (for example A+++ to D) that still apply to products under earlier acts.
	 *
	 * @return array<string,string[]>
	 */
	public static function scales() {
		return array(
			'a-g'      => array( 'A', 'B', 'C', 'D', 'E', 'F', 'G' ),
			'a3plus-d' => array( 'A+++', 'A++', 'A+', 'A', 'B', 'C', 'D' ),
			'a2plus-e' => array( 'A++', 'A+', 'A', 'B', 'C', 'D', 'E' ),
			'a1plus-f' => array( 'A+', 'A', 'B', 'C', 'D', 'E', 'F' ),
		);
	}

	/**
	 * Scale names for the select.
	 *
	 * @return array<string,string>
	 */
	public static function scale_labels() {
		return array(
			'a-g'      => __( 'A to G (current label)', 'plainclause-eu-energy-label' ),
			'a3plus-d' => __( 'A+++ to D (older label)', 'plainclause-eu-energy-label' ),
			'a2plus-e' => __( 'A++ to E (older label)', 'plainclause-eu-energy-label' ),
			'a1plus-f' => __( 'A+ to F (older label)', 'plainclause-eu-energy-label' ),
		);
	}

	/**
	 * Arrow colours, best class first (the green to red of the EU label; the regulation prints them as figures).
	 *
	 * @return string[]
	 */
	public static function colours() {
		return array( '#009a44', '#52ae32', '#c8d400', '#ffdd00', '#fbba00', '#eb690b', '#e2001a' );
	}

	/**
	 * Colour for a class on a scale.
	 *
	 * @param string $class_name Class, e.g. B.
	 * @param string $scale      Scale key.
	 * @return string Hex colour or empty.
	 */
	public static function colour( $class_name, $scale ) {
		$scales = self::scales();
		if ( ! isset( $scales[ $scale ] ) ) {
			return '';
		}
		$i = array_search( $class_name, $scales[ $scale ], true );
		$c = self::colours();
		return false === $i ? '' : $c[ $i ];
	}

	/**
	 * Whether the class is valid on the scale.
	 *
	 * @param string $class_name Class.
	 * @param string $scale      Scale key.
	 * @return bool
	 */
	public static function valid( $class_name, $scale ) {
		$scales = self::scales();
		return isset( $scales[ $scale ] ) && in_array( $class_name, $scales[ $scale ], true );
	}

	/**
	 * Cleans an EPREL registration number (digits only).
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function clean_eprel( $value ) {
		return substr( preg_replace( '/\D/', '', (string) $value ), 0, 12 );
	}

	/**
	 * Public EPREL page for a registration number. Only builds the URL: this plugin never contacts EPREL.
	 *
	 * @param string $number Registration number.
	 * @return string URL or empty.
	 */
	public static function eprel_url( $number ) {
		$number = self::clean_eprel( $number );
		return '' === $number ? '' : 'https://eprel.ec.europa.eu/qr/' . $number;
	}

	/**
	 * Label data of a product, or null if it has no valid class.
	 *
	 * @param int|WC_Product $product Product or ID.
	 * @return array|null
	 */
	public static function get( $product ) {
		$id = $product instanceof WC_Product ? $product->get_id() : (int) $product;
		if ( $id <= 0 ) {
			return null;
		}
		$class_name = (string) get_post_meta( $id, self::CLASS_KEY, true );
		$scale      = (string) get_post_meta( $id, self::SCALE_KEY, true );
		$scale      = '' === $scale ? 'a-g' : $scale;
		if ( ! self::valid( $class_name, $scale ) ) {
			return null;
		}
		$image_id  = (int) get_post_meta( $id, self::IMAGE_KEY, true );
		$sheet_id  = (int) get_post_meta( $id, self::SHEET_ID, true );
		$sheet_url = $sheet_id ? (string) wp_get_attachment_url( $sheet_id ) : '';
		if ( '' === $sheet_url ) {
			$sheet_url = (string) get_post_meta( $id, self::SHEET_URL, true );
		}
		$image_url = $image_id ? (string) wp_get_attachment_url( $image_id ) : '';
		$eprel     = self::clean_eprel( get_post_meta( $id, self::EPREL_KEY, true ) );
		$list      = self::scales()[ $scale ];
		$data      = array(
			'id'        => $id,
			'class'     => $class_name,
			'scale'     => $scale,
			'range'     => array( $list[0], $list[6] ),
			'colour'    => self::colour( $class_name, $scale ),
			'image_id'  => $image_id,
			'image_url' => $image_url,
			'sheet_url' => $sheet_url,
			'eprel'     => $eprel,
			'eprel_url' => self::eprel_url( $eprel ),
		);
		/**
		 * Filters a product's label data.
		 *
		 * @param array $data       Label data.
		 * @param int   $product_id Product ID.
		 */
		return apply_filters( 'pcel_label_data', $data, $id );
	}

	/**
	 * Saves label data (already-sanitised or raw; it is cleaned here). An empty class removes the label.
	 *
	 * @param int   $product_id Product ID.
	 * @param array $in         Keys: class, scale, image_id, sheet_id, sheet_url, eprel. Missing keys stay unchanged.
	 * @return bool False if the class does not fit the scale.
	 */
	public static function save( $product_id, $in ) {
		$product_id = (int) $product_id;
		$scale      = isset( $in['scale'] ) ? sanitize_key( $in['scale'] ) : (string) get_post_meta( $product_id, self::SCALE_KEY, true );
		$scale      = '' === $scale ? 'a-g' : $scale;
		if ( ! isset( self::scales()[ $scale ] ) ) {
			return false;
		}
		if ( isset( $in['class'] ) ) {
			$class_name = strtoupper( trim( (string) $in['class'] ) );
			if ( '' === $class_name ) {
				foreach ( array( self::CLASS_KEY, self::SCALE_KEY ) as $k ) {
					delete_post_meta( $product_id, $k );
				}
				do_action( 'pcel_label_saved', $product_id );
				return true;
			}
			if ( ! self::valid( $class_name, $scale ) ) {
				return false;
			}
			update_post_meta( $product_id, self::CLASS_KEY, $class_name );
		}
		update_post_meta( $product_id, self::SCALE_KEY, $scale );
		if ( array_key_exists( 'image_id', $in ) ) {
			self::set_or_delete( $product_id, self::IMAGE_KEY, absint( $in['image_id'] ) );
		}
		if ( array_key_exists( 'sheet_id', $in ) ) {
			self::set_or_delete( $product_id, self::SHEET_ID, absint( $in['sheet_id'] ) );
		}
		if ( array_key_exists( 'sheet_url', $in ) ) {
			$url = esc_url_raw( (string) $in['sheet_url'], array( 'http', 'https' ) );
			self::set_or_delete( $product_id, self::SHEET_URL, $url );
		}
		if ( array_key_exists( 'eprel', $in ) ) {
			self::set_or_delete( $product_id, self::EPREL_KEY, self::clean_eprel( $in['eprel'] ) );
		}
		/**
		 * Fires after a product's label data was saved or removed.
		 *
		 * @param int $product_id Product ID.
		 */
		do_action( 'pcel_label_saved', $product_id );
		return true;
	}

	/**
	 * Stores a meta value or deletes it when empty.
	 *
	 * @param int    $id    Post ID.
	 * @param string $key   Meta key.
	 * @param mixed  $value Value.
	 */
	private static function set_or_delete( $id, $key, $value ) {
		if ( '' === $value || 0 === $value ) {
			delete_post_meta( $id, $key );
		} else {
			update_post_meta( $id, $key, $value );
		}
	}

	/**
	 * Settings with defaults.
	 *
	 * @return array
	 */
	public static function settings() {
		return array(
			'size'       => in_array( get_option( 'pcel_size', 'medium' ), array( 'small', 'medium', 'large' ), true ) ? get_option( 'pcel_size', 'medium' ) : 'medium',
			'loops'      => 'no' === get_option( 'pcel_loops', 'yes' ) ? 'no' : 'yes',
			'direction'  => 'right' === get_option( 'pcel_direction', 'left' ) ? 'right' : 'left',
			'sheet_text' => (string) get_option( 'pcel_sheet_text', '' ) !== '' ? (string) get_option( 'pcel_sheet_text', '' ) : __( 'Product information sheet', 'plainclause-eu-energy-label' ),
		);
	}

	/**
	 * Arrow height in pixels per size.
	 *
	 * @param string $size Size key.
	 * @return int
	 */
	public static function height( $size ) {
		$h = array(
			'small'  => 28,
			'medium' => 38,
			'large'  => 52,
		);
		return isset( $h[ $size ] ) ? $h[ $size ] : 38;
	}
}
