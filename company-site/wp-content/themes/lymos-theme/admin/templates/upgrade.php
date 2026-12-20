<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Lyhme\License\checkLicense' ) ) {
	require_once LYMOS_THEME_DIR . '/license/checkLicense.php';
}
if ( ! class_exists( '\Lyhme\License\LicenseManager' ) ) {
	require_once LYMOS_THEME_DIR . '/license/licenseManager.php';
}

$status_notice = array(
	'type'    => '',
	'message' => '',
);

if ( isset( $_POST['lymos_submit_license'] ) && check_admin_referer( 'lymos_license_nonce_action', 'lymos_license_nonce' ) ) {
	$license_input = isset( $_POST['lymos_theme_license'] ) ? sanitize_text_field( wp_unslash( $_POST['lymos_theme_license'] ) ) : '';
	$manager       = new \Lyhme\License\LicenseManager( LYMOS_THEME_SLUG, LYMOS_LICENSE_BASE );
	$manager->setLicenseKey( $license_input );

	try {
		$checker = new \Lyhme\License\checkLicense();
		$valid   = $checker->verify();
		delete_transient( 'lymos_theme_pro_state' );
		if ( $valid ) {
			$status_notice['type']    = 'updated';
			$status_notice['message'] = __( 'License verified successfully. Pro features are now active.', 'lymos-theme' );
		} else {
			$status_notice['type']    = 'error';
			$status_notice['message'] = __( 'License verification failed. Please check your key and try again.', 'lymos-theme' );
		}
	} catch ( \Throwable $e ) {

		$status_notice['type']    = 'error';
		$status_notice['message'] = $e->getMessage();
	}
}

$checker        = new \Lyhme\License\checkLicense();
$license_state  = $checker->check();
$license_status = ( is_array( $license_state ) && isset( $license_state['status'] ) ) ? $license_state['status'] : 'invalid';
$is_pro_active  = ( 'valid' === $license_status );
$license_key    = (string) get_option( LYMOS_THEME_SLUG . '_license_key', '' );
?>
<div class="wrap lyhme-upgrade-page">
	<h1 class="lyhme-title"><?php esc_html_e( 'Upgrade to Pro', 'lymos-theme' ); ?></h1>
	<p class="lyhme-subtitle"><?php esc_html_e( 'Activate your Pro license to unlock all premium features.', 'lymos-theme' ); ?></p>

	<?php if ( ! empty( $status_notice['message'] ) ) : ?>
		<div class="<?php echo esc_attr( $status_notice['type'] ); ?> notice"><p><?php echo esc_html( $status_notice['message'] ); ?></p></div>
	<?php endif; ?>

	<div class="lyhme-card lyhme-card-pro">
		<h2 class="lyhme-card-title"><?php esc_html_e( 'License Activation', 'lymos-theme' ); ?></h2>
		<p>
			<strong><?php esc_html_e( 'Current Status:', 'lymos-theme' ); ?></strong>
			<?php if ( $is_pro_active ) : ?>
				<span style="color:#16a34a;"><?php esc_html_e( 'Active', 'lymos-theme' ); ?></span>
			<?php else : ?>
				<span style="color:#dc2626;"><?php esc_html_e( 'Inactive', 'lymos-theme' ); ?></span>
			<?php endif; ?>
		</p>
		<form method="post" action="">
			<?php wp_nonce_field( 'lymos_license_nonce_action', 'lymos_license_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="lymos_theme_license"><?php esc_html_e( 'License Key', 'lymos-theme' ); ?></label>
					</th>
					<td>
						<input type="text" id="lymos_theme_license" name="lymos_theme_license" class="regular-text" value="<?php echo esc_attr( $license_key ); ?>" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'After activation, all Pro feature settings will appear in Customizer and work on frontend.', 'lymos-theme' ); ?></p>
					</td>
				</tr>
			</table>
			<?php if (! $is_pro_active) : ?>
				<p>
					<button type="submit" name="lymos_submit_license" class="button button-primary"><?php esc_html_e( 'Verify & Activate License', 'lymos-theme' ); ?></button>
				</p>
			<?php endif; ?>
		</form>
	</div>

	<div class="lyhme-cards">
		<div class="lyhme-card lyhme-card-basic">
			<h2 class="lyhme-card-title"><?php esc_html_e( 'Basic (Free)', 'lymos-theme' ); ?></h2>
			<ul class="lyhme-features">
				<li>✅ <?php esc_html_e( 'Core theme features', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Responsive layout', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Typography options', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Sticky header', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Icon options', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Color options', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Related products', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Back to top button', 'lymos-theme' ); ?></li>
				<li>❌ <?php esc_html_e( 'Site layouts option', 'lymos-theme' ); ?></li>
			</ul>
		</div>
		<div class="lyhme-card lyhme-card-pro">
			<div class="lyhme-badge"><?php esc_html_e( 'Recommended', 'lymos-theme' ); ?></div>
			<h2 class="lyhme-card-title"><?php esc_html_e( 'Pro Version', 'lymos-theme' ); ?></h2>
			<ul class="lyhme-features">
				<li>✅ <?php esc_html_e( 'Typography options', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Sticky header', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Icon options', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Color options', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Related products', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Back to top button', 'lymos-theme' ); ?></li>
				<li>✅ <?php esc_html_e( 'Site layouts option', 'lymos-theme' ); ?></li>
			</ul>
			<div class="lyhme-pricing">
				<div class="lyhme-price">$5.99</div>
				<div class="lyhme-price-desc"><?php esc_html_e( 'One-time payment, lifetime access', 'lymos-theme' ); ?></div>
				<a href="https://yourwebsite.com/pro-upgrade" target="_blank" class="lyhme-button"><?php esc_html_e( 'Buy Pro', 'lymos-theme' ); ?></a>
			</div>
		</div>
	</div>
</div>
