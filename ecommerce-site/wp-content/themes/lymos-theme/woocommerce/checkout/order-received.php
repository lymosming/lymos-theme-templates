<?php
/**
 * "Order received" message.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/order-received.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.8.0
 *
 * @var WC_Order|false $order
 */

defined( 'ABSPATH' ) || exit;

$message = apply_filters(
	'woocommerce_thankyou_order_received_text',
	esc_html__( 'Thank you. Your order has been received.', 'woocommerce' ),
	$order
);
?>
<div class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received los-order-received-card">
	<span class="los-order-received-icon" aria-hidden="true">
		<svg viewBox="0 0 20 20" focusable="false">
			<path d="M7.8 14.4 3.9 10.5l1.4-1.4 2.5 2.5 6.9-6.9 1.4 1.4z"></path>
		</svg>
	</span>

	<div class="los-order-received-content">
		<p class="los-order-received-title"><?php echo wp_kses_post( $message ); ?></p>

		<?php if ( $order && $order->get_billing_email() ) : ?>
			<p class="los-order-received-note">
				<?php
				printf(
					/* translators: %s: billing email */
					esc_html__( 'A confirmation email has been sent to %s.', 'woocommerce' ),
					'<strong>' . esc_html( $order->get_billing_email() ) . '</strong>'
				);
				?>
			</p>
		<?php endif; ?>
	</div>
</div>
