<?php
/**
 * My Addresses
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'Billing address', 'woocommerce' ),
			'shipping' => __( 'Shipping address', 'woocommerce' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'Billing address', 'woocommerce' ),
		),
		$customer_id
	);
}

$oldcol = 1;
$col    = 1;
?>

<div class="los-account-section los-account-addresses">
	<?php do_action( 'los_before_account_addresses' ); ?>

	<p class="los-account-addresses-intro">
		<?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'The following addresses will be used on the checkout page by default.', 'woocommerce' ) ); ?>
	</p>

	<?php if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) : ?>
		<div class="u-columns woocommerce-Addresses col2-set addresses los-account-addresses-grid">
	<?php endif; ?>

	<?php foreach ( $get_addresses as $name => $address_title ) : ?>
		<?php
		$address = wc_get_account_formatted_address( $name );
		$col     = $col * -1;
		$oldcol  = $oldcol * -1;
		?>
		<div class="u-column<?php echo $col < 0 ? 1 : 2; ?> col-<?php echo $oldcol < 0 ? 1 : 2; ?> woocommerce-Address los-address-card">
			<header class="woocommerce-Address-title title los-address-card-head">
				<h2 class="los-address-card-title"><?php echo esc_html( $address_title ); ?></h2>
				<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="edit los-address-card-edit">
					<?php
					printf(
						$address ? esc_html__( 'Edit %s', 'woocommerce' ) : esc_html__( 'Add %s', 'woocommerce' ),
						esc_html( $address_title )
					);
					?>
				</a>
			</header>
			<address class="los-address-card-content">
				<?php if ( $address ) : ?>
					<?php echo wp_kses_post( $address ); ?>
				<?php else : ?>
					<p class="los-address-empty"><?php esc_html_e( 'You have not set up this type of address yet.', 'woocommerce' ); ?></p>
				<?php endif; ?>
				<?php do_action( 'woocommerce_my_account_after_my_address', $name ); ?>
			</address>
		</div>
	<?php endforeach; ?>

	<?php if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) : ?>
		</div>
	<?php endif; ?>

	<?php do_action( 'los_after_account_addresses' ); ?>
</div>
