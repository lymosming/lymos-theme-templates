<?php
defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product->is_purchasable() ) {
	return;
}

echo wc_get_stock_html( $product ); // WPCS: XSS ok.

if ( $product->is_in_stock() ) : ?>

	<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

	<form class="cart los-cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
		<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

		<?php
		do_action( 'woocommerce_before_add_to_cart_quantity' );

		?>
		<div class="los-quantity">
			<label class="los-quantity-tip"><?php echo __('Quantity', 'lymos-theme'); ?>:</label>
		<?php
		?>
			<div class="los-qty-control" data-los-qty-control>
				<button type="button" class="los-qty-btn los-qty-btn-minus" aria-label="<?php echo esc_attr__( 'Decrease quantity', 'lymos-theme' ); ?>">-</button>
				<?php
				echo woocommerce_quantity_input(
					array(
						'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
						'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
						'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
					),
					$product,
					false
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
				<button type="button" class="los-qty-btn los-qty-btn-plus" aria-label="<?php echo esc_attr__( 'Increase quantity', 'lymos-theme' ); ?>">+</button>
			</div>
		<?php
		?>
		</div>
		<?php
		do_action( 'woocommerce_after_add_to_cart_quantity' );
		?>
		<div class="los-cart-action">
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt los-btn-primary"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
		</div>

		<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
	</form>

	<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
	<script>
	(function() {
		if (window.losQtyButtonsBound) {
			return;
		}
		window.losQtyButtonsBound = true;

		function toFixedByStep(value, step) {
			var stepText = String(step || 1);
			var parts = stepText.split('.');
			var precision = parts.length > 1 ? parts[1].length : 0;

			return precision > 0 ? value.toFixed(precision) : String(Math.round(value));
		}

		document.addEventListener('click', function(event) {
			var button = event.target.closest('.los-qty-btn');
			if (!button) {
				return;
			}

			var control = button.closest('[data-los-qty-control]');
			var input = control ? control.querySelector('input.qty') : null;
			if (!input) {
				return;
			}

			var step = parseFloat(input.step);
			var min = input.min !== '' ? parseFloat(input.min) : -Infinity;
			var max = input.max !== '' ? parseFloat(input.max) : Infinity;
			var current = parseFloat(input.value);

			if (!isFinite(step) || step <= 0) {
				step = 1;
			}
			if (!isFinite(current)) {
				current = isFinite(min) ? min : 0;
			}

			var next = button.classList.contains('los-qty-btn-minus') ? current - step : current + step;
			next = isFinite(min) ? Math.max(min, next) : next;
			next = isFinite(max) ? Math.min(max, next) : next;

			input.value = toFixedByStep(next, step);
			input.dispatchEvent(new Event('input', { bubbles: true }));
			input.dispatchEvent(new Event('change', { bubbles: true }));
		});
	})();
	</script>

<?php endif; ?>
