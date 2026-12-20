<?php
$home_url        = home_url();
$topbar          = get_theme_mod( 'topbar-content' );
$container_class = 'container';

if ( function_exists( 'lymos_is_pro_active' ) && lymos_is_pro_active() ) {
	$layout = lymos_get_pro_theme_mod( 'lymos_pro_site_layout', 'container' );
	if ( in_array( $layout, array( 'container', 'full-width', 'boxed-layout' ), true ) ) {
		$container_class = $layout;
	}
}

$site_logo = get_theme_mod( 'site-logo' );
$header_class = array( 'los-header', 'los-header-white' );

if ( function_exists( 'lymos_get_pro_bool_theme_mod' ) && lymos_get_pro_bool_theme_mod( 'lymos_pro_sticky_header', false ) ) {
	$header_class[] = 'sticky';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div class="los-page-content <?php echo esc_attr( $container_class ); ?>">

	<?php if ( $topbar ) : ?>
	<div class="los-topbar">
		<?php echo wp_kses_post( $topbar ); ?>
	</div>
	<?php endif; ?>

	<header class="<?php echo esc_attr( implode( ' ', $header_class ) ); ?>" id="site-header">
		<div class="los-header-inner">
			<div class="los-header-item los-header-left">
				<div class="los-logo">
					<a href="<?php echo esc_url( $home_url ); ?>" aria-label="<?php esc_attr_e( 'Go to homepage', 'lymos-theme' ); ?>">
						<?php if ( $site_logo ) : ?>
							<img class="site-logo" src="<?php echo esc_url( $site_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<?php else : ?>
							<span class="los-logo-fallback"><?php echo esc_html( strtoupper( substr( get_bloginfo( 'name' ), 0, 1 ) ) ); ?></span>
						<?php endif; ?>
					</a>
				</div>
				<div class="los-title">
					<a href="<?php echo esc_url( $home_url ); ?>">
						<span class="los-site-name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					</a>
				</div>
			</div>
			<div class="los-header-item los-header-center">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container_class' => 'primary-navigation',
						'menu_class'      => 'los-main-menu',
					)
				);
			}
			?>
			</div>
			<div class="los-header-item los-header-right">
				<?php do_action( 'los-header-right' ); ?>
			</div>
		</div>

		<div class="mobile-menu-dropdown" id="mobile-menu-dropdown" aria-hidden="true">
			<?php
			$mobile_location = has_nav_menu( 'mobile' ) ? 'mobile' : 'primary';
			wp_nav_menu(
				array(
					'theme_location'  => $mobile_location,
					'container_class' => 'mobile-primary-navigation',
					'menu_class'      => 'los-mobile-menu',
				)
			);
			?>
		</div>
	</header>
