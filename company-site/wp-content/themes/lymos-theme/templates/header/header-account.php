<?php
$account_url = wp_login_url();

if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
	$account_url = wc_get_page_permalink( 'myaccount' );
}

$register_url = wp_registration_url();
?>
<div class="los-header-action los-account-action">
	<a class="los-header-icon-btn los-account-link" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'lymos-theme' ); ?>">
		<span class="los-icon los-icon-user" aria-hidden="true">
			<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
				<path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-4.4 0-8 2.4-8 5.3V21h16v-1.7c0-2.9-3.6-5.3-8-5.3z"/>
			</svg>
		</span>
		<span class="los-account-text">
			<?php if ( is_user_logged_in() ) : ?>
				<?php esc_html_e( 'My Account', 'lymos-theme' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'Login', 'lymos-theme' ); ?>
			<?php endif; ?>
		</span>
	</a>
	<?php if ( ! is_user_logged_in() ) : ?>
		<a class="los-register-link" href="<?php echo esc_url( $register_url ); ?>"><?php esc_html_e( 'Register', 'lymos-theme' ); ?></a>
	<?php endif; ?>
</div>
