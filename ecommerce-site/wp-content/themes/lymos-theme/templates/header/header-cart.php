<?php
if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_cart_url' ) ) {
	return;
}

$class = '';
if ( function_exists( 'is_cart' ) && is_cart() ) {
	$class = 'current-menu-item';
}

$cart_count = 0;
$subtotal   = '';

if ( function_exists( 'WC' ) && WC() && WC()->cart ) {
	$cart_count = (int) WC()->cart->get_cart_contents_count();
	$subtotal   = WC()->cart->get_cart_subtotal();
}
?>
<div class="los-header-action los-cart-action-wrap" id="site-header-cart">
	<a class="los-header-icon-btn cart-contents <?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'lymos-theme' ); ?>" aria-label="<?php esc_attr_e( 'Shopping cart', 'lymos-theme' ); ?>">
		<span class="los-icon los-icon-cart" aria-hidden="true">
			<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
				<path d="M8 20a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm9 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zM4.3 3h-2a1 1 0 0 0 0 2h1.2l2.1 9.4A2 2 0 0 0 7.6 16h8.8a2 2 0 0 0 1.9-1.4l1.6-5a1 1 0 0 0-1-1.3H7.2L6.8 6H20a1 1 0 1 0 0-2H6.3A2 2 0 0 0 4.3 3z"/>
			</svg>
		</span>
		<span class="los-cart-count"><?php echo esc_html( $cart_count ); ?></span>
	</a>
	<div id="min-cart-content" class="min-cart-content" aria-hidden="true">
		<div class="los-mini-cart-head">
			<span class="los-mini-cart-title"><?php esc_html_e( 'Mini Cart', 'lymos-theme' ); ?></span>
			<span class="los-mini-cart-subtotal"><?php echo wp_kses_post( $subtotal ); ?></span>
		</div>
		<div class="widget_shopping_cart_content">
			<?php
			if ( function_exists( 'woocommerce_mini_cart' ) ) {
				woocommerce_mini_cart();
			}
			?>
		</div>
	</div>
</div>
