<?php
class lymosHeader{

	public function __construct(){
		$this->_init();
	}

	private function _init(){
		$this->_addHooks();
	}

	private function _addHooks(){
		add_action('lymos_header', [$this, 'genHeader']);
		add_action('los-header-right', [$this, 'headerCart'], 1);
		add_action('los-header-right', [$this, 'headerAccount'], 2);
		add_action('los-header-right', [$this, 'headerMobileMenu'], 3);
		add_filter('woocommerce_add_to_cart_fragments', [$this, 'headerCartFragments']);
	}

	public function genHeader(){
		// require_once 'template/header.php';
	}

	public function headerCart(){
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		if ( ! $this->showHeaderElement( 'lymos_pro_show_cart_icon', true ) ) {
			return;
		}
		get_template_part('templates/header/header-cart');
	}

	public function headerMobileMenu(){
		if ( ! $this->showHeaderElement( 'lymos_pro_show_mobile_menu_icon', true ) ) {
			return;
		}
		get_template_part('templates/header/header-mobile-menu');
	}

	public function headerAccount(){
		if ( ! $this->showHeaderElement( 'lymos_pro_show_account_icon', true ) ) {
			return;
		}
		get_template_part('templates/header/header-account');
	}

	private function showHeaderElement( $mod_name, $default = true ) {
		if ( ! function_exists( 'lymos_is_pro_active' ) || ! lymos_is_pro_active() ) {
			return true;
		}

		if ( ! function_exists( 'lymos_get_pro_bool_theme_mod' ) ) {
			return $default;
		}

		return lymos_get_pro_bool_theme_mod( $mod_name, $default );
	}

	public function headerCartFragments($fragments){
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC() || ! WC()->cart ) {
			return $fragments;
		}

		$cart_count = (int) WC()->cart->get_cart_contents_count();
		$subtotal   = WC()->cart->get_cart_subtotal();

		$fragments['#site-header-cart .cart-contents .los-cart-count'] =
			'<span class="los-cart-count">' . esc_html( $cart_count ) . '</span>';

		$fragments['#site-header-cart .los-mini-cart-subtotal'] =
			'<span class="los-mini-cart-subtotal">' . wp_kses_post( $subtotal ) . '</span>';

		return $fragments;
	}
}
