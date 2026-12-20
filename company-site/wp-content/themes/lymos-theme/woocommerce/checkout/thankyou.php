<?php
/**
 * Thank you page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="woocommerce-order los-thankyou-page">
	<?php if ( $order ) : ?>
		<?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>
			<div class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed los-thankyou-failed">
				<p class="los-thankyou-failed-text">
					<?php esc_html_e( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' ); ?>
				</p>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions los-thankyou-failed-actions">
					<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button pay los-thankyou-btn"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
					<?php if ( is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button pay los-thankyou-btn los-thankyou-btn--ghost"><?php esc_html_e( 'My account', 'woocommerce' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		<?php else : ?>
			<div class="los-thankyou-main">
				<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>

				<div class="woocommerce-thankyou-order-details los-thankyou-overview">
					<div class="los-thankyou-overview-item los-thankyou-overview-item--order">
						<span class="los-label"><?php esc_html_e( 'Order number:', 'woocommerce' ); ?></span>
						<strong><?php echo esc_html( $order->get_order_number() ); ?></strong>
					</div>

					<div class="los-thankyou-overview-item los-thankyou-overview-item--date">
						<span class="los-label"><?php esc_html_e( 'Date:', 'woocommerce' ); ?></span>
						<strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
					</div>

					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
						<div class="los-thankyou-overview-item los-thankyou-overview-item--email">
							<span class="los-label"><?php esc_html_e( 'Email:', 'woocommerce' ); ?></span>
							<strong><?php echo esc_html( $order->get_billing_email() ); ?></strong>
						</div>
					<?php endif; ?>

					<div class="los-thankyou-overview-item los-thankyou-overview-item--total">
						<span class="los-label"><?php esc_html_e( 'Total:', 'woocommerce' ); ?></span>
						<strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
					</div>

					<?php if ( $order->get_payment_method_title() ) : ?>
						<div class="los-thankyou-overview-item los-thankyou-overview-item--payment">
							<span class="los-label"><?php esc_html_e( 'Payment method:', 'woocommerce' ); ?></span>
							<strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
						</div>
					<?php endif; ?>
				</div>

				<div class="los-thankyou-actions">
					<a class="button los-thankyou-btn" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
						<?php esc_html_e( 'Continue shopping', 'woocommerce' ); ?>
					</a>
					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() ) : ?>
						<a class="button los-thankyou-btn los-thankyou-btn--ghost" href="<?php echo esc_url( $order->get_view_order_url() ); ?>">
							<?php esc_html_e( 'View order details', 'woocommerce' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
		<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
	<?php else : ?>
		<div class="los-thankyou-main">
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
		</div>
	<?php endif; ?>
</div>
