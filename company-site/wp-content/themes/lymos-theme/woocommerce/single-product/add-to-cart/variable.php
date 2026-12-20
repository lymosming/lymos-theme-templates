<?php
/**
 * Variable product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/variable.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$attribute_keys  = array_keys( $attributes );
$variations_json = wp_json_encode( $available_variations );
$variations_attr = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );

do_action( 'woocommerce_before_add_to_cart_form' ); ?>

<form class="variations_form cart los-variations-cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $variations_attr; // WPCS: XSS ok. ?>">
	<?php do_action( 'woocommerce_before_variations_form' ); ?>

	<?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>
		<p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'woocommerce' ) ) ); ?></p>
	<?php else : ?>
		<div class="variations los-variation-tabs" role="presentation">
			<?php foreach ( $attributes as $attribute_name => $options ) : ?>
				<?php
				$attribute_id = sanitize_title( $attribute_name );
				$field_name   = 'attribute_' . $attribute_id;
				$selected     = isset( $_REQUEST[ $field_name ] ) ? wc_clean( wp_unslash( $_REQUEST[ $field_name ] ) ) : $product->get_variation_default_attribute( $attribute_name ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				?>
				<div class="los-variation-row" data-attribute_name="<?php echo esc_attr( $field_name ); ?>">
					<div class="label">
						<label for="<?php echo esc_attr( $attribute_id ); ?>"><?php echo esc_html( wc_attribute_label( $attribute_name ) ); ?></label>
					</div>
					<div class="value">
						<select
							id="<?php echo esc_attr( $attribute_id ); ?>"
							class="los-native-variation-select"
							name="<?php echo esc_attr( $field_name ); ?>"
							data-attribute_name="<?php echo esc_attr( $field_name ); ?>"
							data-show_option_none="yes"
						>
							<option value=""><?php echo esc_html__( 'Choose an option', 'woocommerce' ); ?></option>
							<?php if ( ! empty( $options ) ) : ?>
								<?php
								if ( $product && taxonomy_exists( $attribute_name ) ) {
									$terms = wc_get_product_terms(
										$product->get_id(),
										$attribute_name,
										array(
											'fields' => 'all',
										)
									);

									foreach ( $terms as $term ) {
										if ( ! in_array( $term->slug, $options, true ) ) {
											continue;
										}

										printf(
											'<option value="%1$s" %2$s>%3$s</option>',
											esc_attr( $term->slug ),
											selected( sanitize_title( $selected ), $term->slug, false ),
											esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute_name, $product ) )
										);
									}
								} else {
									foreach ( $options as $option ) {
										$selected_value = sanitize_title( $selected ) === $selected ? sanitize_title( $option ) : $option;

										printf(
											'<option value="%1$s" %2$s>%3$s</option>',
											esc_attr( $option ),
											selected( $selected, $selected_value, false ),
											esc_html( apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute_name, $product ) )
										);
									}
								}
								?>
							<?php endif; ?>
						</select>

						<div class="los-variation-options" role="radiogroup" aria-label="<?php echo esc_attr( wc_attribute_label( $attribute_name ) ); ?>">
							<?php if ( ! empty( $options ) ) : ?>
								<?php
								if ( $product && taxonomy_exists( $attribute_name ) ) {
									$terms = wc_get_product_terms(
										$product->get_id(),
										$attribute_name,
										array(
											'fields' => 'all',
										)
									);

									foreach ( $terms as $term ) {
										if ( ! in_array( $term->slug, $options, true ) ) {
											continue;
										}

										$is_active = sanitize_title( $selected ) === $term->slug;
										?>
										<button type="button" class="los-variation-option<?php echo $is_active ? ' active' : ''; ?>" data-value="<?php echo esc_attr( $term->slug ); ?>" role="radio" aria-checked="<?php echo $is_active ? 'true' : 'false'; ?>">
											<?php echo esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute_name, $product ) ); ?>
										</button>
										<?php
									}
								} else {
									foreach ( $options as $option ) {
										$option_key = sanitize_title( $selected ) === $selected ? sanitize_title( $option ) : $option;
										$is_active  = $selected === $option_key;
										?>
										<button type="button" class="los-variation-option<?php echo $is_active ? ' active' : ''; ?>" data-value="<?php echo esc_attr( $option ); ?>" role="radio" aria-checked="<?php echo $is_active ? 'true' : 'false'; ?>">
											<?php echo esc_html( apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute_name, $product ) ); ?>
										</button>
										<?php
									}
								}
								?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<?php
			/**
			 * Filters the reset variation button.
			 *
			 * @since 2.5.0
			 *
			 * @param string $button The reset variation button HTML.
			 */
			echo wp_kses_post( apply_filters( 'woocommerce_reset_variations_link', '<a class="reset_variations" href="#" aria-label="' . esc_attr__( 'Clear options', 'woocommerce' ) . '">' . esc_html__( 'Clear', 'woocommerce' ) . '</a>' ) );
			?>
		</div>
		<div class="reset_variations_alert screen-reader-text" role="alert" aria-live="polite" aria-relevant="all"></div>
		<?php do_action( 'woocommerce_after_variations_table' ); ?>

		<div class="single_variation_wrap">
			<?php
				/**
				 * Hook: woocommerce_before_single_variation.
				 */
				do_action( 'woocommerce_before_single_variation' );

				/**
				 * Hook: woocommerce_single_variation. Used to output the cart button and placeholder for variation data.
				 *
				 * @since 2.4.0
				 * @hooked woocommerce_single_variation - 10 Empty div for variation data.
				 * @hooked woocommerce_single_variation_add_to_cart_button - 20 Qty and cart button.
				 */
				do_action( 'woocommerce_single_variation' );

				/**
				 * Hook: woocommerce_after_single_variation.
				 */
				do_action( 'woocommerce_after_single_variation' );
			?>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>

<?php
do_action( 'woocommerce_after_add_to_cart_form' );
