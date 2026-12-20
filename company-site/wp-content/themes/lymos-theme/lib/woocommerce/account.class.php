<?php
class lymosAccount {

	public function __construct() {
		$this->_init();
	}

	private function _init() {
		$this->_addHooks();
	}

	private function _addHooks() {
		add_action( 'los_before_account_navigation', array( $this, 'renderAccountNavHeader' ) );
		add_action( 'woocommerce_account_dashboard', array( $this, 'renderDashboardHint' ), 5 );
	}

	public function renderAccountNavHeader() {
		if ( ! is_account_page() || ! is_user_logged_in() ) {
			return;
		}

		$user = wp_get_current_user();
		?>
		<div class="los-myaccount-nav-head">
			<div class="los-myaccount-nav-avatar"><?php echo esc_html( strtoupper( substr( $user->display_name ? $user->display_name : $user->user_login, 0, 1 ) ) ); ?></div>
			<div class="los-myaccount-nav-user">
				<strong><?php echo esc_html( $user->display_name ? $user->display_name : $user->user_login ); ?></strong>
				<span><?php echo esc_html( $user->user_email ); ?></span>
			</div>
		</div>
		<?php
	}

	public function renderDashboardHint() {
		if ( ! is_account_page() || ! is_user_logged_in() ) {
			return;
		}
		?>
		<div class="los-myaccount-hint">
			<?php esc_html_e( 'Tip: You can manage orders, addresses and account details from the left menu.', 'lymos-theme' ); ?>
		</div>
		<?php
	}
}
