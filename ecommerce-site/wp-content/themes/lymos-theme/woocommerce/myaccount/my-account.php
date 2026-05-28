<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="los-myaccount-wrap">
	<?php do_action( 'los_before_myaccount' ); ?>

	<div class="los-myaccount-layout">
		<?php
		do_action( 'woocommerce_account_navigation' );
		?>

		<div class="woocommerce-MyAccount-content los-myaccount-content">
			<?php do_action( 'los_before_myaccount_content' ); ?>
			<?php do_action( 'woocommerce_account_content' ); ?>
			<?php do_action( 'los_after_myaccount_content' ); ?>
		</div>
	</div>

	<?php do_action( 'los_after_myaccount' ); ?>
</div>
