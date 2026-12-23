<?php
/**
 * Front-end display: the nested-display arrow near the price, the label dialog and the information sheet link.
 *
 * The arrow follows the online display rules for the label (for example Annex VIII of Delegated Regulation
 * (EU) 2019/2013 for electronic displays): an arrow in the class colour, the class letter in white, the class
 * range in black, shown near the price and linking to the label.
 *
 * @package PCEL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Display.
 */
class PCEL_Display {

	/**
	 * Placements already printed in this request ("context:product id"), so block themes that fire both the
	 * classic hooks and block filters show each arrow once.
	 *
	 * @var array<string,bool>
	 */
	private static $done = array();

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'single' ), 11 );
		add_action( 'woocommerce_after_shop_loop_item_title', array( __CLASS__, 'loop_item' ), 11 );
		add_filter( 'render_block', array( __CLASS__, 'block_price' ), 999, 3 );
	}

	/**
	 * Registers the stylesheet and script as files; the arrow size is added as a custom property.
	 */
	public static function register_assets() {
		wp_register_style( 'pcel-front', PCEL_URL . 'assets/css/pcel-front.css', array(), PCEL_VERSION );
		$s = PCEL_Data::settings();
		wp_add_inline_style( 'pcel-front', '.pcel-label{--pcel-h:' . (int) PCEL_Data::height( $s['size'] ) . 'px}' );
		wp_register_script(
			'pcel-front',
			PCEL_URL . 'assets/js/pcel-front.js',
			array(),
			PCEL_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_front_page() ) ) {
			wp_enqueue_style( 'pcel-front' );
			wp_enqueue_script( 'pcel-front' );
		}
	}

	/**
	 * Classic hook: single product.
	 */
	public static function single() {
		global $product;
		if ( $product instanceof WC_Product ) {
			// Output is escaped in html().
			echo self::once( 'single', $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Classic hook: shop and category loops.
	 */
	public static function loop_item() {
		global $product;
		if ( $product instanceof WC_Product && 'yes' === PCEL_Data::settings()['loops'] && ! wp_is_block_theme() ) {
			echo self::once( 'loop', $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Block themes: after the Product Price block.
	 *
	 * @param string   $content Block HTML.
	 * @param array    $parsed  Parsed block.
	 * @param WP_Block $block   Block instance.
	 * @return string
	 */
	public static function block_price( $content, $parsed, $block = null ) {
		if ( ! is_array( $parsed ) || 'woocommerce/product-price' !== ( $parsed['blockName'] ?? '' ) ) {
			return $content;
		}
		$id = 0;
		if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
			$id = (int) $block->context['postId'];
		}
		if ( ! $id ) {
			$id = (int) get_the_ID();
		}
		if ( $id <= 0 ) {
			return $content;
		}
		$ctx = ( is_singular( 'product' ) && get_queried_object_id() === $id ) ? 'single' : 'loop';
		if ( 'loop' === $ctx && 'yes' !== PCEL_Data::settings()['loops'] ) {
			return $content;
		}
		return $content . self::once( $ctx, $id );
	}

	/**
	 * Renders a placement once per request.
	 *
	 * @param string $ctx Context.
	 * @param int    $id  Product ID.
	 * @return string
	 */
	private static function once( $ctx, $id ) {
		$key = $ctx . ':' . $id;
		if ( isset( self::$done[ $key ] ) ) {
			return '';
		}
		$html = self::html( $id, array( 'context' => $ctx ) );
		if ( '' !== $html ) {
			self::$done[ $key ] = true;
		}
		return $html;
	}

	/**
	 * Builds the label markup (arrow, information sheet link, EPREL link). Escaped.
	 *
	 * @param int   $product_id Product ID.
	 * @param array $args       context, sheet (bool, default true), eprel (bool, default true).
	 * @return string Empty when the product has no label data.
	 */
	public static function html( $product_id, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'context' => 'single',
				'sheet'   => true,
				'eprel'   => true,
			)
		);
		$d    = PCEL_Data::get( $product_id );
		if ( ! $d ) {
			return '';
		}
		$s     = PCEL_Data::settings();
		$index = array_search( $d['class'], PCEL_Data::scales()[ $d['scale'] ], true );
		$name  = sprintf(
			/* translators: 1: energy class, e.g. B. 2: best class on the scale. 3: worst class on the scale. */
			__( 'Energy efficiency class %1$s, on a scale from %2$s to %3$s', 'plainclause-eu-energy-label' ),
			$d['class'],
			$d['range'][0],
			$d['range'][1]
		);
		$inner = '<span class="pcel-arrow__cls" aria-hidden="true">' . esc_html( $d['class'] ) . '</span><span class="pcel-arrow__range" aria-hidden="true"><span>' . esc_html( $d['range'][0] ) . '</span><span>&#8593;</span><span>' . esc_html( $d['range'][1] ) . '</span></span>';
		$cls   = 'pcel-arrow pcel-arrow--' . $s['direction'] . ' pcel-c' . (int) $index;

		if ( '' !== $d['image_url'] ) {
			$arrow = '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( $d['image_url'] ) . '" target="_blank" rel="noopener" data-pcel-img="' . esc_url( $d['image_url'] ) . '" data-pcel-alt="' . esc_attr( sprintf( /* translators: %s: the energy efficiency class. */ __( 'EU energy label, class %s', 'plainclause-eu-energy-label' ), $d['class'] ) ) . '" data-pcel-close="' . esc_attr__( 'Close', 'plainclause-eu-energy-label' ) . '" aria-haspopup="dialog" aria-label="' . esc_attr( $name . '. ' . __( 'Opens the energy label.', 'plainclause-eu-energy-label' ) ) . '">' . $inner . '</a>';
		} elseif ( '' !== $d['eprel_url'] ) {
			$arrow = '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( $d['eprel_url'] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $name . '. ' . __( 'Opens the EPREL database entry.', 'plainclause-eu-energy-label' ) ) . '">' . $inner . '</a>';
		} else {
			$arrow = '<span class="' . esc_attr( $cls ) . '" role="img" aria-label="' . esc_attr( $name ) . '">' . $inner . '</span>';
		}

		$out = '<div class="pcel-label pcel-label--' . esc_attr( sanitize_key( $args['context'] ) ) . '">' . $arrow;
		if ( $args['sheet'] && '' !== $d['sheet_url'] ) {
			$out .= '<a class="pcel-sheet" href="' . esc_url( $d['sheet_url'] ) . '" target="_blank" rel="noopener">' . esc_html( $s['sheet_text'] ) . '</a>';
		}
		if ( $args['eprel'] && '' !== $d['eprel_url'] ) {
			$out .= '<a class="pcel-eprel" href="' . esc_url( $d['eprel_url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'EPREL database entry', 'plainclause-eu-energy-label' ) . '</a>';
		}
		$out .= '</div>';
		wp_enqueue_style( 'pcel-front' );
		wp_enqueue_script( 'pcel-front' );
		return $out;
	}
}
