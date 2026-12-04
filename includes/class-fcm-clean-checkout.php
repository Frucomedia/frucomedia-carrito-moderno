<?php
/**
 * Checkout sin distracciones: en el checkout y en el pago de pedidos pendientes se usa una plantilla
 * propia con cabecera y footer mínimos, en lugar de la cabecera y el footer del tema.
 */

defined( 'ABSPATH' ) || exit;

class FCM_Clean_Checkout {

	const MENU_LOCATION = 'fcm_checkout_footer';

	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'register_menu' ), 20 );
		if ( ! FCM_Settings::get( 'clean_checkout' ) ) {
			return;
		}
		add_filter( 'template_include', array( __CLASS__, 'template' ), 999 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 30 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		// Popup Maker: ningún popup en el checkout limpio.
		add_filter( 'pum_popup_is_loadable', array( __CLASS__, 'no_popups' ), 99 );
	}

	public static function no_popups( $loadable ) {
		return self::is_active_here() ? false : $loadable;
	}

	public static function register_menu() {
		register_nav_menus(
			array(
				self::MENU_LOCATION => __( 'Distraction-free checkout: footer', 'frucomedia-carrito-moderno' ),
			)
		);
	}

	/**
	 * Checkout o pago de un pedido pendiente. Nunca «pedido recibido» (ahí vuelve la web normal).
	 */
	public static function is_active_here() {
		if ( ! FCM_Settings::get( 'clean_checkout' ) || is_admin() || ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return false;
		}
		if ( is_wc_endpoint_url( 'order-received' ) ) {
			return false;
		}
		// Solo los demás puntos finales del checkout que son de pago.
		if ( is_wc_endpoint_url() && ! is_wc_endpoint_url( 'order-pay' ) ) {
			return false;
		}
		return (bool) apply_filters( 'fcm_clean_checkout_active', true );
	}

	public static function is_order_pay() {
		return function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-pay' );
	}

	public static function template( $template ) {
		if ( ! self::is_active_here() ) {
			return $template;
		}
		$ours = FCM_DIR . 'templates/checkout-clean.php';
		return is_readable( $ours ) ? $ours : $template;
	}

	public static function assets() {
		if ( ! self::is_active_here() ) {
			return;
		}
		wp_enqueue_style( 'fcm-clean', FCM_URL . 'assets/fcm-clean.css', array(), FCM_VERSION );
		$accent = sanitize_hex_color( FCM_Settings::get( 'accent' ) );
		wp_add_inline_style( 'fcm-clean', ':root{--fcm-clean-accent:' . ( $accent ? $accent : '#111111' ) . ';}' );
	}

	public static function body_class( $classes ) {
		if ( self::is_active_here() ) {
			$classes[] = 'fcm-clean-checkout';
		}
		return $classes;
	}

	/**
	 * Logo: imagen elegida en los ajustes → logo personalizado de WordPress → nombre del sitio.
	 */
	public static function logo_html() {
		$name  = get_bloginfo( 'name' );
		$home  = home_url( '/' );
		$img   = '';
		// Tamaño completo con srcset: el navegador elige la versión justa (nítida en pantallas retina).
		$attr  = array(
			'class'    => 'fcm-clean-logo__img',
			'alt'      => $name,
			'loading'  => 'eager',
			'decoding' => 'async',
			'sizes'    => '(max-width: 767px) 200px, 260px',
		);
		$image = absint( FCM_Settings::get( 'clean_logo' ) );
		if ( $image ) {
			$img = wp_get_attachment_image( $image, 'full', false, $attr );
		}
		if ( ! $img ) {
			$custom = absint( get_theme_mod( 'custom_logo' ) );
			if ( $custom ) {
				$img = wp_get_attachment_image( $custom, 'full', false, $attr );
			}
		}
		$inner = $img ? $img : '<span class="fcm-clean-logo__text">' . esc_html( $name ) . '</span>';
		return '<a class="fcm-clean-logo" href="' . esc_url( $home ) . '" rel="home">' . $inner . '</a>';
	}

	/** Destino y texto del enlace de volver. */
	public static function back_link() {
		if ( self::is_order_pay() ) {
			return array(
				'url'   => home_url( '/' ),
				'label' => __( 'Back to shop', 'frucomedia-carrito-moderno' ),
			);
		}
		return array(
			'url'   => wc_get_cart_url(),
			'label' => __( 'Back to cart', 'frucomedia-carrito-moderno' ),
		);
	}

	/**
	 * Enlaces del footer: el menú asignado a la ubicación propia o, si no hay, Condiciones y Privacidad.
	 */
	public static function footer_links_html() {
		if ( has_nav_menu( self::MENU_LOCATION ) ) {
			$menu = wp_nav_menu(
				array(
					'theme_location' => self::MENU_LOCATION,
					'container'      => false,
					'menu_class'     => 'fcm-clean-links',
					'depth'          => 1,
					'fallback_cb'    => false,
					'echo'           => false,
				)
			);
			if ( $menu ) {
				return $menu;
			}
		}
		$links = array();
		$terms = function_exists( 'wc_terms_and_conditions_page_id' ) ? wc_terms_and_conditions_page_id() : 0;
		if ( $terms && 'publish' === get_post_status( $terms ) ) {
			$links[] = array( get_permalink( $terms ), get_the_title( $terms ) );
		}
		$privacy = get_privacy_policy_url();
		if ( $privacy ) {
			$pid     = (int) get_option( 'wp_page_for_privacy_policy' );
			$links[] = array( $privacy, $pid ? get_the_title( $pid ) : __( 'Privacy Policy' ) );
		}
		if ( ! $links ) {
			return '';
		}
		$html = '<ul class="fcm-clean-links">';
		foreach ( $links as $link ) {
			$html .= '<li><a href="' . esc_url( $link[0] ) . '">' . esc_html( wp_strip_all_tags( $link[1] ) ) . '</a></li>';
		}
		return $html . '</ul>';
	}
}
