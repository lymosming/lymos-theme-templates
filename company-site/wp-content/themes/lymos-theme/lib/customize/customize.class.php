<?php
class lymosCustomize {
	public function __construct() {
		add_action( 'customize_register', array( $this, 'register' ) );
	}

	public function register( $wp_customize ) {
		$is_pro = function_exists( 'lymos_is_pro_active' ) && lymos_is_pro_active();

		$wp_customize->add_panel(
			'global',
			array(
				'title'    => __( 'Global', 'lymostheme' ),
				'priority' => 22,
			)
		);

		$wp_customize->add_panel(
			'header-build',
			array(
				'title'    => __( 'Header Build', 'lymostheme' ),
				'priority' => 26,
			)
		);

		$wp_customize->add_panel(
			'footer-build',
			array(
				'title'    => __( 'Footer Build', 'lymostheme' ),
				'priority' => 30,
			)
		);

		$this->registerBaseHeader( $wp_customize );
		$this->registerBaseFooter( $wp_customize );

		if ( $is_pro ) {
			$this->registerProControls( $wp_customize );
		} else {
			$this->registerProLockedNotice( $wp_customize );
		}
	}

	private function registerBaseHeader( $wp_customize ) {
		$wp_customize->add_section(
			'topbar',
			array(
				'title'    => __( 'Top Bar', 'lymostheme' ),
				'panel'    => 'header-build',
				'priority' => 9,
			)
		);

		$wp_customize->add_setting(
			'topbar-content',
			array(
				'default'           => '',
				'transport'         => 'refresh',
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'topbar-content',
			array(
				'label'   => __( 'Topbar Content', 'lymostheme' ),
				'type'    => 'text',
				'section' => 'topbar',
			)
		);

		$wp_customize->add_section(
			'header-title-logo',
			array(
				'title'    => __( 'Site Title & Logo', 'lymostheme' ),
				'panel'    => 'header-build',
				'priority' => 10,
			)
		);

		$wp_customize->add_setting(
			'site-logo',
			array(
				'default'   => '',
				'transport' => 'refresh',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'site-logo',
				array(
					'label'   => __( 'Site Logo', 'lymostheme' ),
					'section' => 'header-title-logo',
				)
			)
		);
	}

	private function registerBaseFooter( $wp_customize ) {
		$wp_customize->add_section(
			'footer-style',
			array(
				'title'    => 'Footer Style',
				'panel'    => 'footer-build',
				'priority' => 30,
			)
		);

		$wp_customize->add_setting(
			'lymos_footer_copyright_text',
			array(
				'default'           => 'Copyright - Lymos Theme',
				'transport'         => 'refresh',
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'lymos_footer_copyright_text',
			array(
				'label'   => __( 'Copyright Text', 'lymostheme' ),
				'type'    => 'text',
				'section' => 'footer-style',
			)
		);
	}

	private function registerProControls( $wp_customize ) {
		$wp_customize->add_section(
			'lymos_pro_typography',
			array(
				'title'    => __( 'Pro: Typography Options', 'lymostheme' ),
				'panel'    => 'global',
				'priority' => 12,
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_body_font_family',
			array(
				'default'           => 'inherit',
				'sanitize_callback' => array( $this, 'sanitizeFontFamily' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_body_font_family',
			array(
				'label'   => __( 'Body Font Family', 'lymostheme' ),
				'section' => 'lymos_pro_typography',
				'type'    => 'select',
				'choices' => $this->fontChoices(),
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_heading_font_family',
			array(
				'default'           => 'inherit',
				'sanitize_callback' => array( $this, 'sanitizeFontFamily' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_heading_font_family',
			array(
				'label'   => __( 'Heading Font Family', 'lymostheme' ),
				'section' => 'lymos_pro_typography',
				'type'    => 'select',
				'choices' => $this->fontChoices(),
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_body_font_size',
			array(
				'default'           => 16,
				'sanitize_callback' => array( $this, 'sanitizeBodyFontSize' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_body_font_size',
			array(
				'label'       => __( 'Body Font Size (px)', 'lymostheme' ),
				'section'     => 'lymos_pro_typography',
				'type'        => 'number',
				'input_attrs' => array(
					'min' => 12,
					'max' => 22,
				),
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_heading_weight',
			array(
				'default'           => 700,
				'sanitize_callback' => array( $this, 'sanitizeHeadingWeight' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_heading_weight',
			array(
				'label'       => __( 'Heading Weight', 'lymostheme' ),
				'section'     => 'lymos_pro_typography',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 400,
					'max'  => 900,
					'step' => 100,
				),
			)
		);

		$wp_customize->add_section(
			'lymos_pro_colors',
			array(
				'title'    => __( 'Pro: Color Options', 'lymostheme' ),
				'panel'    => 'global',
				'priority' => 13,
			)
		);
		$this->addColorControl( $wp_customize, 'lymos_pro_primary_color', __( 'Primary Color', 'lymostheme' ), 'lymos_pro_colors', '#ff7a00' );
		$this->addColorControl( $wp_customize, 'lymos_pro_accent_color', __( 'Accent Color', 'lymostheme' ), 'lymos_pro_colors', '#fff5ed' );
		$this->addColorControl( $wp_customize, 'lymos_pro_text_color', __( 'Text Color', 'lymostheme' ), 'lymos_pro_colors', '#111827' );
		$this->addColorControl( $wp_customize, 'lymos_pro_header_background', __( 'Header Background', 'lymostheme' ), 'lymos_pro_colors', '#ffffff' );

		$wp_customize->add_section(
			'lymos_pro_site_layout',
			array(
				'title'    => __( 'Pro: Site Layouts Option', 'lymostheme' ),
				'panel'    => 'global',
				'priority' => 14,
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_site_layout',
			array(
				'default'           => 'container',
				'sanitize_callback' => array( $this, 'sanitizeSiteLayout' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_site_layout',
			array(
				'label'   => __( 'Site Layout', 'lymostheme' ),
				'section' => 'lymos_pro_site_layout',
				'type'    => 'select',
				'choices' => array(
					'container'    => __( 'Container', 'lymostheme' ),
					'full-width'   => __( 'Full Width', 'lymostheme' ),
					'boxed-layout' => __( 'Boxed', 'lymostheme' ),
				),
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_boxed_width',
			array(
				'default'           => 1280,
				'sanitize_callback' => array( $this, 'sanitizeBoxedWidth' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_boxed_width',
			array(
				'label'       => __( 'Boxed Width (px)', 'lymostheme' ),
				'section'     => 'lymos_pro_site_layout',
				'type'        => 'number',
				'input_attrs' => array(
					'min' => 980,
					'max' => 1680,
				),
			)
		);

		$wp_customize->add_section(
			'lymos_pro_header_options',
			array(
				'title'    => __( 'Pro: Sticky Header & Icon Options', 'lymostheme' ),
				'panel'    => 'header-build',
				'priority' => 20,
			)
		);
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_sticky_header', __( 'Enable Sticky Header', 'lymostheme' ), 'lymos_pro_header_options', true );
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_show_account_icon', __( 'Show Account Icon', 'lymostheme' ), 'lymos_pro_header_options', true );
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_show_cart_icon', __( 'Show Cart Icon', 'lymostheme' ), 'lymos_pro_header_options', true );
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_show_mobile_menu_icon', __( 'Show Mobile Menu Icon', 'lymostheme' ), 'lymos_pro_header_options', true );
		$wp_customize->add_setting(
			'lymos_pro_icon_size',
			array(
				'default'           => 20,
				'sanitize_callback' => array( $this, 'sanitizeIconSize' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_icon_size',
			array(
				'label'       => __( 'Icon Size (px)', 'lymostheme' ),
				'section'     => 'lymos_pro_header_options',
				'type'        => 'number',
				'input_attrs' => array(
					'min' => 16,
					'max' => 32,
				),
			)
		);
		$this->addColorControl( $wp_customize, 'lymos_pro_icon_color', __( 'Icon Color', 'lymostheme' ), 'lymos_pro_header_options', '#111827' );
		$this->addColorControl( $wp_customize, 'lymos_pro_icon_background', __( 'Icon Background', 'lymostheme' ), 'lymos_pro_header_options', '#ffffff' );

		$wp_customize->add_section(
			'lymos_pro_shop',
			array(
				'title'    => __( 'Pro: Related Products', 'lymostheme' ),
				'panel'    => 'global',
				'priority' => 18,
			)
		);
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_related_products_enable', __( 'Enable Related Products', 'lymostheme' ), 'lymos_pro_shop', true );
		$wp_customize->add_setting(
			'lymos_pro_related_products_limit',
			array(
				'default'           => 4,
				'sanitize_callback' => array( $this, 'sanitizeRelatedLimit' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_related_products_limit',
			array(
				'label'       => __( 'Products Count', 'lymostheme' ),
				'section'     => 'lymos_pro_shop',
				'type'        => 'number',
				'input_attrs' => array(
					'min' => 1,
					'max' => 8,
				),
			)
		);
		$wp_customize->add_setting(
			'lymos_pro_related_products_columns',
			array(
				'default'           => 4,
				'sanitize_callback' => array( $this, 'sanitizeRelatedColumns' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_related_products_columns',
			array(
				'label'       => __( 'Columns', 'lymostheme' ),
				'section'     => 'lymos_pro_shop',
				'type'        => 'number',
				'input_attrs' => array(
					'min' => 1,
					'max' => 4,
				),
			)
		);

		$wp_customize->add_section(
			'lymos_pro_back_to_top',
			array(
				'title'    => __( 'Pro: Back To Top Button', 'lymostheme' ),
				'panel'    => 'global',
				'priority' => 19,
			)
		);
		$this->addCheckboxControl( $wp_customize, 'lymos_pro_back_to_top_enable', __( 'Enable Back To Top Button', 'lymostheme' ), 'lymos_pro_back_to_top', true );
		$wp_customize->add_setting(
			'lymos_pro_back_to_top_icon',
			array(
				'default'           => 'arrow',
				'sanitize_callback' => array( $this, 'sanitizeBackToTopIcon' ),
			)
		);
		$wp_customize->add_control(
			'lymos_pro_back_to_top_icon',
			array(
				'label'   => __( 'Icon Style', 'lymostheme' ),
				'section' => 'lymos_pro_back_to_top',
				'type'    => 'select',
				'choices' => array(
					'arrow'   => __( 'Arrow', 'lymostheme' ),
					'chevron' => __( 'Chevron', 'lymostheme' ),
				),
			)
		);
	}

	private function registerProLockedNotice( $wp_customize ) {
		$wp_customize->add_section(
			'lymos_pro_locked',
			array(
				'title'       => __( 'Pro Features (Locked)', 'lymostheme' ),
				'panel'       => 'global',
				'priority'    => 90,
				'description' => __( 'Activate your Pro license in Lymos theme > Upgrade to unlock Typography options, Sticky header, Icon options, Color options, Related Products, Back to Top button and Site Layouts option.', 'lymostheme' ),
			)
		);
	}

	private function addColorControl( $wp_customize, $key, $label, $section, $default ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$key,
				array(
					'label'   => $label,
					'section' => $section,
				)
			)
		);
	}

	private function addCheckboxControl( $wp_customize, $key, $label, $section, $default = false ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $default ? '1' : '0',
				'sanitize_callback' => array( $this, 'sanitizeCheckbox' ),
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => $section,
				'type'    => 'checkbox',
			)
		);
	}

	private function fontChoices() {
		return array(
			'inherit'                 => __( 'Theme Default', 'lymostheme' ),
			'"Segoe UI", sans-serif'  => 'Segoe UI',
			'"Poppins", sans-serif'   => 'Poppins',
			'"Roboto", sans-serif'    => 'Roboto',
			'Georgia, serif'          => 'Georgia',
			'"Courier New", monospace' => 'Courier New',
		);
	}

	public function sanitizeCheckbox( $value ) {
		return ! empty( $value ) ? '1' : '0';
	}

	public function sanitizeFontFamily( $value ) {
		$choices = $this->fontChoices();
		return array_key_exists( $value, $choices ) ? $value : 'inherit';
	}

	public function sanitizeBodyFontSize( $value ) {
		$value = absint( $value );
		return max( 12, min( 22, $value ) );
	}

	public function sanitizeHeadingWeight( $value ) {
		$value = absint( $value );
		return max( 400, min( 900, $value ) );
	}

	public function sanitizeSiteLayout( $value ) {
		$allowed = array( 'container', 'full-width', 'boxed-layout' );
		return in_array( $value, $allowed, true ) ? $value : 'container';
	}

	public function sanitizeBoxedWidth( $value ) {
		$value = absint( $value );
		return max( 980, min( 1680, $value ) );
	}

	public function sanitizeIconSize( $value ) {
		$value = absint( $value );
		return max( 16, min( 32, $value ) );
	}

	public function sanitizeRelatedLimit( $value ) {
		$value = absint( $value );
		return max( 1, min( 8, $value ) );
	}

	public function sanitizeRelatedColumns( $value ) {
		$value = absint( $value );
		return max( 1, min( 4, $value ) );
	}

	public function sanitizeBackToTopIcon( $value ) {
		return in_array( $value, array( 'arrow', 'chevron' ), true ) ? $value : 'arrow';
	}
}
