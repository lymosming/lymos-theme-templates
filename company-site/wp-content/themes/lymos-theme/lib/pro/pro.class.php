<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'lymos_is_pro_active' ) ) {
	function lymos_is_pro_active( $force = false ) {
		return lymosPro::isProActive( $force );
	}
}

if ( ! function_exists( 'lymos_get_pro_theme_mod' ) ) {
	function lymos_get_pro_theme_mod( $name, $default = '' ) {
		return lymosPro::getProThemeMod( $name, $default );
	}
}

if ( ! function_exists( 'lymos_get_pro_bool_theme_mod' ) ) {
	function lymos_get_pro_bool_theme_mod( $name, $default = false ) {
		return lymosPro::getProBoolThemeMod( $name, $default );
	}
}

class lymosPro {
	private static $is_pro = null;

	private $pro_theme_mods = array(
		'lymos_pro_body_font_family',
		'lymos_pro_heading_font_family',
		'lymos_pro_body_font_size',
		'lymos_pro_heading_weight',
		'lymos_pro_sticky_header',
		'lymos_pro_icon_size',
		'lymos_pro_icon_color',
		'lymos_pro_icon_background',
		'lymos_pro_show_account_icon',
		'lymos_pro_show_cart_icon',
		'lymos_pro_show_mobile_menu_icon',
		'lymos_pro_primary_color',
		'lymos_pro_accent_color',
		'lymos_pro_text_color',
		'lymos_pro_header_background',
		'lymos_pro_related_products_enable',
		'lymos_pro_related_products_limit',
		'lymos_pro_related_products_columns',
		'lymos_pro_back_to_top_enable',
		'lymos_pro_back_to_top_icon',
		'lymos_pro_site_layout',
		'lymos_pro_boxed_width',
	);

	public function __construct() {
		$this->addHooks();
	}

	public static function isProActive( $force = false ) {
		if ( ! $force && null !== self::$is_pro ) {
			return self::$is_pro;
		}

		$cache_key = 'lymos_theme_pro_state';
		if ( ! $force ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached ) {
				self::$is_pro = ( '1' === (string) $cached );
				return self::$is_pro;
			}
		}

		if ( ! class_exists( '\Lyhme\License\checkLicense' ) ) {
			require_once LYMOS_THEME_DIR . '/license/checkLicense.php';
		}

		try {
			$checker = new \Lyhme\License\checkLicense();
			$result  = $checker->check();
			$valid   = is_array( $result ) && isset( $result['status'] ) && 'valid' === $result['status'];
		} catch ( \Throwable $e ) {
			$valid = false;
		}

		self::$is_pro = (bool) $valid;
		set_transient( $cache_key, self::$is_pro ? '1' : '0', 10 * MINUTE_IN_SECONDS );
		return self::$is_pro;
	}

	public static function getProThemeMod( $name, $default = '' ) {
		if ( ! self::isProActive() ) {
			return $default;
		}

		return get_theme_mod( $name, $default );
	}

	public static function getProBoolThemeMod( $name, $default = false ) {
		$value = self::getProThemeMod( $name, $default ? '1' : '0' );
		return in_array( (string) $value, array( '1', 'true', 'yes', 'on' ), true );
	}

	private function addHooks() {
		foreach ( $this->pro_theme_mods as $mod_name ) {
			add_filter( 'pre_set_theme_mod_' . $mod_name, array( $this, 'guardThemeMod' ), 10, 2 );
		}

		add_filter( 'body_class', array( $this, 'addBodyClasses' ) );
		add_action( 'wp_head', array( $this, 'printDynamicStyles' ), 120 );
		add_action( 'wp_enqueue_scripts', array( $this, 'localizeFrontScript' ), 40 );
		add_action( 'wp_footer', array( $this, 'renderBackToTopButton' ), 30 );
		add_action( 'wp', array( $this, 'controlRelatedProducts' ), 20 );
	}

	public function guardThemeMod( $value, $old_value ) {
		if ( self::isProActive() ) {
			return $value;
		}

		return $old_value;
	}

	public function addBodyClasses( $classes ) {
		if ( ! self::isProActive() ) {
			$classes[] = 'lymos-pro-inactive';
			return $classes;
		}

		$classes[] = 'lymos-pro-active';
		$layout    = self::getProThemeMod( 'lymos_pro_site_layout', 'container' );
		$classes[] = 'lymos-layout-' . sanitize_html_class( $layout );

		if ( self::getProBoolThemeMod( 'lymos_pro_sticky_header', true ) ) {
			$classes[] = 'lymos-pro-sticky-header';
		}

		return $classes;
	}

	public function printDynamicStyles() {
		if ( ! self::isProActive() ) {
			return;
		}

		$primary_color = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_primary_color', '#ff7a00' ) );
		$accent_color  = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_accent_color', '#fff5ed' ) );
		$text_color    = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_text_color', '#111827' ) );
		$header_bg     = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_header_background', '#ffffff' ) );
		$icon_color    = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_icon_color', '#111827' ) );
		$icon_bg       = sanitize_hex_color( self::getProThemeMod( 'lymos_pro_icon_background', '#ffffff' ) );
		$icon_size     = absint( self::getProThemeMod( 'lymos_pro_icon_size', 20 ) );
		$icon_size     = max( 16, min( 32, $icon_size ) );

		$body_font       = wp_strip_all_tags( self::getProThemeMod( 'lymos_pro_body_font_family', 'inherit' ) );
		$heading_font    = wp_strip_all_tags( self::getProThemeMod( 'lymos_pro_heading_font_family', 'inherit' ) );
		$body_font_size  = absint( self::getProThemeMod( 'lymos_pro_body_font_size', 16 ) );
		$body_font_size  = max( 12, min( 22, $body_font_size ) );
		$heading_weight  = absint( self::getProThemeMod( 'lymos_pro_heading_weight', 700 ) );
		$heading_weight  = max( 400, min( 900, $heading_weight ) );
		$site_layout     = self::getProThemeMod( 'lymos_pro_site_layout', 'container' );
		$boxed_width     = absint( self::getProThemeMod( 'lymos_pro_boxed_width', 1280 ) );
		$boxed_width     = max( 980, min( 1680, $boxed_width ) );
		$body_font_css   = ( 'inherit' === $body_font ) ? 'inherit' : $body_font;
		$heading_font_css = ( 'inherit' === $heading_font ) ? 'inherit' : $heading_font;
		?>
		<style id="lymos-pro-dynamic-style">
			:root{
				--lymos-primary-color: <?php echo esc_html( $primary_color ? $primary_color : '#ff7a00' ); ?>;
				--lymos-accent-color: <?php echo esc_html( $accent_color ? $accent_color : '#fff5ed' ); ?>;
				--lymos-text-color: <?php echo esc_html( $text_color ? $text_color : '#111827' ); ?>;
				--lymos-header-bg: <?php echo esc_html( $header_bg ? $header_bg : '#ffffff' ); ?>;
			}
			body{
				color: var(--lymos-text-color);
				font-size: <?php echo esc_html( $body_font_size ); ?>px;
				font-family: <?php echo esc_html( $body_font_css ); ?>;
			}
			h1,h2,h3,h4,h5,h6{
				font-family: <?php echo esc_html( $heading_font_css ); ?>;
				font-weight: <?php echo esc_html( $heading_weight ); ?>;
			}
			.los-header{
				background: var(--lymos-header-bg);
			}
			.los-header .menu-item.current-menu-item > a,
			.los-header .menu-item > a:hover{
				color: var(--lymos-primary-color);
				background: var(--lymos-accent-color);
			}
			.los-header .menu-item > a,
			.los-header .los-site-name,
			.los-header .los-register-link{
				color: var(--lymos-text-color);
			}
			.los-header-icon-btn,
			.mobile-menu-icon{
				color: <?php echo esc_html( $icon_color ? $icon_color : '#111827' ); ?>;
				background: <?php echo esc_html( $icon_bg ? $icon_bg : '#ffffff' ); ?>;
				border-radius: 8px;
			}
			.los-header-icon-btn .los-icon{
				width: <?php echo esc_html( $icon_size ); ?>px;
				height: <?php echo esc_html( $icon_size ); ?>px;
			}
			.los-cart-count{
				background: var(--lymos-primary-color);
			}
			.woocommerce a.button,
			.woocommerce button.button,
			.woocommerce input.button{
				background: var(--lymos-primary-color);
				border-color: var(--lymos-primary-color);
			}
			<?php if ( 'boxed-layout' === $site_layout ) : ?>
			body{
				background: #f6f7fb;
			}
			.los-page-content.boxed-layout{
				width: min(100%, <?php echo esc_html( $boxed_width ); ?>px);
				margin-left: auto;
				margin-right: auto;
				background: #fff;
				box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
			}
			@media screen and (max-width: 768px){
				.los-page-content.boxed-layout{
					width: 100%;
					box-shadow: none;
				}
			}
			<?php endif; ?>
			.lymos-back-to-top{
				position: fixed;
				right: 22px;
				bottom: 26px;
				z-index: 120;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				width: 44px;
				height: 44px;
				border: 0;
				border-radius: 999px;
				background: var(--lymos-primary-color);
				color: #fff;
				box-shadow: 0 12px 25px rgba(0,0,0,0.2);
				opacity: 0;
				visibility: hidden;
				transform: translateY(10px);
				transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
				cursor: pointer;
			}
			.lymos-back-to-top.is-visible{
				opacity: 1;
				visibility: visible;
				transform: translateY(0);
			}
			.lymos-back-to-top svg{
				width: 18px;
				height: 18px;
				fill: currentColor;
			}
			@media screen and (max-width: 768px){
				.lymos-back-to-top{
					right: 14px;
					bottom: 16px;
					width: 40px;
					height: 40px;
				}
			}
		</style>
		<?php
	}

	public function localizeFrontScript() {
		if ( ! wp_script_is( 'los-main-js', 'enqueued' ) ) {
			return;
		}

		$is_pro              = self::isProActive();
		$back_to_top_enabled = $is_pro && self::getProBoolThemeMod( 'lymos_pro_back_to_top_enable', true );

		wp_localize_script(
			'los-main-js',
			'lymosProSettings',
			array(
				'isPro'               => $is_pro,
				'backToTopEnabled'    => $back_to_top_enabled,
				'backToTopTriggerPx'  => 240,
				'backToTopSelector'   => '.lymos-back-to-top',
			)
		);
	}

	public function renderBackToTopButton() {
		if ( ! self::isProActive() || ! self::getProBoolThemeMod( 'lymos_pro_back_to_top_enable', true ) ) {
			return;
		}

		$icon_style = self::getProThemeMod( 'lymos_pro_back_to_top_icon', 'arrow' );
		?>
		<button class="lymos-back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'lymos-theme' ); ?>">
			<?php if ( 'chevron' === $icon_style ) : ?>
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.7 14.7a1 1 0 0 1 0-1.4l4.6-4.6a1 1 0 0 1 1.4 0l4.6 4.6a1 1 0 1 1-1.4 1.4L12 10.8l-3.9 3.9a1 1 0 0 1-1.4 0z"/></svg>
			<?php else : ?>
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12.7 4.3a1 1 0 0 0-1.4 0l-7 7a1 1 0 1 0 1.4 1.4L11 7.4V19a1 1 0 1 0 2 0V7.4l5.3 5.3a1 1 0 0 0 1.4-1.4l-7-7z"/></svg>
			<?php endif; ?>
		</button>
		<?php
	}

	public function controlRelatedProducts() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

		if ( ! self::isProActive() || ! self::getProBoolThemeMod( 'lymos_pro_related_products_enable', true ) ) {
			return;
		}

		add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
		add_filter( 'woocommerce_output_related_products_args', array( $this, 'filterRelatedProductArgs' ) );
	}

	public function filterRelatedProductArgs( $args ) {
		if ( ! self::isProActive() ) {
			return $args;
		}

		$limit   = absint( self::getProThemeMod( 'lymos_pro_related_products_limit', 4 ) );
		$columns = absint( self::getProThemeMod( 'lymos_pro_related_products_columns', 4 ) );

		$args['posts_per_page'] = max( 1, min( 8, $limit ) );
		$args['columns']        = max( 1, min( 4, $columns ) );
		return $args;
	}
}
