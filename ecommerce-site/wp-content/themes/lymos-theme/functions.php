<?php

if(! defined('ABSPATH')){
	exit;
}
define('LYMOS_THEME_DIR', dirname(__FILE__));
define('LYMOS_THEME_PATH', __FILE__);
define('LYMOS_SITE', 'https://lymoswp.fly.dev');
define('LYMOS_THEME_NAME', 'LymosTheme');
if(! defined('LYMOS_LICENSE_BASE')){
	define('LYMOS_LICENSE_BASE', 'http://127.0.0.1:8000');
}
define('LYMOS_THEME_SLUG', 'lymos-theme');
class lymosTheme{

	const VERSION = '1.0';
	public $widget_class = null;
	const SUFFIX = '';

	public function __construct(){
		$this->_requrieFiles();
		$this->_init();
	}

	private function _init(){
		define('THEME_URI', get_template_directory_uri());
		$this->_initHooks();
		
	}

	private function _initHooks(){
		if(is_admin()){
			add_action('admin_enqueue_scripts', [$this, 'adminScript']);
		}else{
			add_action('init', [$this, 'maybeDisableEmojis']);
			add_action('wp_enqueue_scripts', [$this, 'linkFrontCss']);
			add_action('wp_enqueue_scripts', [$this, 'linkFrontJs']);
			add_action('wp_enqueue_scripts', [$this, 'maybeLocalizeGoogleFonts'], 999);
			add_action( 'wp_head', array( $this, 'metaViewport' ), 1 );
			add_action('wp_head', [$this, 'maybePreloadFonts'], 2);
		}
	}

	public function adminScript(){
		wp_register_style( 'lyhme-admin-style', THEME_URI . '/assets/css/lyhme-admin' . self::SUFFIX . '.css', [], self::VERSION );
        wp_enqueue_style( 'lyhme-admin-style' );
		wp_enqueue_script( 'lyhme-admin-js', THEME_URI . '/assets/js/lyhme-admin' . self::SUFFIX . '.js', [], self::VERSION, true );
	}

	public function metaViewport() {

		// Meta viewport.
		$viewport = '<meta name="viewport" content="width=device-width, initial-scale=1">';

		// Apply filters for child theme tweaking.
		echo apply_filters( 'los_meta_viewport', $viewport ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}

	public function linkFrontCss(){
		$main_css_path = get_template_directory() . '/assets/css/los' . self::SUFFIX . '.css';
		$main_css_ver  = file_exists( $main_css_path ) ? filemtime( $main_css_path ) : self::VERSION;

		wp_enqueue_style('los-slick-css', THEME_URI . '/assets/lib/slick/slick' . self::SUFFIX . '.css', false, self::VERSION);
		wp_enqueue_style('los-slick-theme-css', THEME_URI . '/assets/lib/slick/slick-theme' . self::SUFFIX . '.css', false, self::VERSION);
		wp_enqueue_style('los-main-css', THEME_URI . '/assets/css/los' . self::SUFFIX . '.css', false, $main_css_ver);
	}

	public function linkFrontJs(){
		$main_js_path = get_template_directory() . '/assets/js/los' . self::SUFFIX . '.js';
		$main_js_ver  = file_exists( $main_js_path ) ? filemtime( $main_js_path ) : self::VERSION;
		$main_js_deps = ['jquery'];

		if ( class_exists( 'WooCommerce' ) ) {
			$main_js_deps[] = 'wc-cart-fragments';
		}

		wp_enqueue_script('los-slick-js', THEME_URI . '/assets/lib/slick/slick' . self::SUFFIX . '.js', ['jquery'], self::VERSION);
		wp_enqueue_script('los-main-js', THEME_URI . '/assets/js/los' . self::SUFFIX . '.js', $main_js_deps, $main_js_ver);
	}

	private function isSettingEnabled($option_key){
		return get_option($option_key, '0') === '1';
	}

	public function maybeDisableEmojis(){
		if(! $this->isSettingEnabled('lymostheme_disable_emojis')){
			return;
		}

		remove_action('wp_head', 'print_emoji_detection_script', 7);
		remove_action('admin_print_scripts', 'print_emoji_detection_script');
		remove_action('wp_print_styles', 'print_emoji_styles');
		remove_action('admin_print_styles', 'print_emoji_styles');
		remove_filter('the_content_feed', 'wp_staticize_emoji');
		remove_filter('comment_text_rss', 'wp_staticize_emoji');
		remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
		add_filter('tiny_mce_plugins', [$this, 'filterDisableEmojisTinyMce']);
		add_filter('wp_resource_hints', [$this, 'filterDisableEmojisDnsPrefetch'], 10, 2);
	}

	public function filterDisableEmojisTinyMce($plugins){
		if(! is_array($plugins)){
			return $plugins;
		}

		return array_diff($plugins, ['wpemoji']);
	}

	public function filterDisableEmojisDnsPrefetch($urls, $relation_type){
		if('dns-prefetch' !== $relation_type){
			return $urls;
		}

		$emoji_svg_url = apply_filters('emoji_svg_url', 'https://s.w.org/images/core/emoji/2/svg/');
		return array_diff($urls, [$emoji_svg_url]);
	}

	public function maybeLocalizeGoogleFonts(){
		if(! $this->isSettingEnabled('lymostheme_load_google_fonts_locally')){
			return;
		}

		global $wp_styles;

		if(! ($wp_styles instanceof \WP_Styles) || empty($wp_styles->queue)){
			return;
		}

		foreach($wp_styles->queue as $handle){
			if(empty($wp_styles->registered[$handle]) || empty($wp_styles->registered[$handle]->src)){
				continue;
			}

			$src = $wp_styles->registered[$handle]->src;
			$src = $this->normalizeStyleSourceUrl($src, $wp_styles->base_url);

			if(stripos($src, 'fonts.googleapis.com') === false){
				continue;
			}

			$localized_css = $this->buildLocalizedGoogleFontsCss($src);
			if($localized_css === ''){
				continue;
			}

			wp_dequeue_style($handle);
			wp_deregister_style($handle);

			$local_handle = 'lymos-local-fonts-' . sanitize_key($handle);
			wp_register_style($local_handle, false, [], self::VERSION);
			wp_enqueue_style($local_handle);
			wp_add_inline_style($local_handle, $localized_css);
		}
	}

	private function normalizeStyleSourceUrl($src, $base_url){
		if(strpos($src, '//') === 0){
			return 'https:' . $src;
		}

		if(preg_match('#^https?://#i', $src)){
			return $src;
		}

		if(strpos($src, '/') === 0){
			return home_url($src);
		}

		$base = untrailingslashit((string) $base_url);
		return $base . '/' . ltrim($src, '/');
	}

	private function buildLocalizedGoogleFontsCss($google_css_url){
		$cache_key = 'lymos_local_font_css_' . md5($google_css_url);
		$cached_css = get_transient($cache_key);
		if(is_string($cached_css) && $cached_css !== ''){
			return $cached_css;
		}

		$response = wp_remote_get($google_css_url, ['timeout' => 20]);
		if(is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200){
			return '';
		}

		$css = (string) wp_remote_retrieve_body($response);
		if($css === ''){
			return '';
		}

		preg_match_all('/url\((["\']?)([^)\s]+)\1\)/i', $css, $matches);
		if(empty($matches[2])){
			set_transient($cache_key, $css, DAY_IN_SECONDS);
			return $css;
		}

		foreach($matches[2] as $original_font_url){
			$original_font_url = trim($original_font_url);
			if($original_font_url === '' || stripos($original_font_url, 'data:') === 0){
				continue;
			}

			$download_url = $original_font_url;
			if(strpos($download_url, '//') === 0){
				$download_url = 'https:' . $download_url;
			}

			if(! preg_match('#^https?://#i', $download_url)){
				continue;
			}

			$local_font_url = $this->downloadAndCacheFont($download_url);
			if($local_font_url === ''){
				continue;
			}

			$css = str_replace($original_font_url, $local_font_url, $css);
		}

		set_transient($cache_key, $css, DAY_IN_SECONDS);
		return $css;
	}

	private function downloadAndCacheFont($remote_font_url){
		$path = (string) wp_parse_url($remote_font_url, PHP_URL_PATH);
		$ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
		$allowed_exts = ['woff2', 'woff', 'ttf', 'otf', 'eot', 'svg'];

		if($ext === '' || ! in_array($ext, $allowed_exts, true)){
			return '';
		}

		$fonts_dir = trailingslashit(get_template_directory()) . 'assets/fonts/google';
		if(! file_exists($fonts_dir)){
			wp_mkdir_p($fonts_dir);
		}

		$file_name = 'google-' . md5($remote_font_url) . '.' . $ext;
		$file_path = trailingslashit($fonts_dir) . $file_name;

		if(! file_exists($file_path)){
			$response = wp_remote_get($remote_font_url, ['timeout' => 20]);
			if(is_wp_error($response) || (int) wp_remote_retrieve_response_code($response) !== 200){
				return '';
			}

			$body = wp_remote_retrieve_body($response);
			if($body === ''){
				return '';
			}

			if(file_put_contents($file_path, $body) === false){
				return '';
			}
		}

		return trailingslashit(get_template_directory_uri()) . 'assets/fonts/google/' . $file_name;
	}

	public function maybePreloadFonts(){
		if(! $this->isSettingEnabled('lymostheme_enable_preload_fonts')){
			return;
		}

		$font_urls = $this->collectLocalFontUrls();
		if(empty($font_urls)){
			return;
		}

		foreach($font_urls as $font_url){
			$ext = strtolower(pathinfo((string) wp_parse_url($font_url, PHP_URL_PATH), PATHINFO_EXTENSION));
			$type = $this->fontMimeTypeByExt($ext);

			printf(
				'<link rel="preload" href="%1$s" as="font" type="%2$s" crossorigin="anonymous" />' . PHP_EOL,
				esc_url($font_url),
				esc_attr($type)
			);
		}
	}

	private function collectLocalFontUrls(){
		$fonts_root = trailingslashit(get_template_directory()) . 'assets/fonts';
		if(! is_dir($fonts_root)){
			return [];
		}

		$allowed_exts = ['woff2', 'woff', 'ttf', 'otf'];
		$collected = [];

		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator($fonts_root, FilesystemIterator::SKIP_DOTS)
		);

		foreach($iterator as $file){
			if(! $file->isFile()){
				continue;
			}

			$ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
			if(! in_array($ext, $allowed_exts, true)){
				continue;
			}

			$absolute_path = str_replace('\\', '/', $file->getPathname());
			$relative_path = str_replace(str_replace('\\', '/', trailingslashit(get_template_directory())), '', $absolute_path);
			$collected[]   = trailingslashit(get_template_directory_uri()) . ltrim($relative_path, '/');
		}

		usort($collected, function($a, $b){
			$a_ext = strtolower(pathinfo((string) wp_parse_url($a, PHP_URL_PATH), PATHINFO_EXTENSION));
			$b_ext = strtolower(pathinfo((string) wp_parse_url($b, PHP_URL_PATH), PATHINFO_EXTENSION));

			if($a_ext === $b_ext){
				return strcmp($a, $b);
			}

			if($a_ext === 'woff2'){
				return -1;
			}

			if($b_ext === 'woff2'){
				return 1;
			}

			return strcmp($a_ext, $b_ext);
		});

		return array_slice(array_values(array_unique($collected)), 0, 6);
	}

	private function fontMimeTypeByExt($ext){
		$types = [
			'woff2' => 'font/woff2',
			'woff'  => 'font/woff',
			'ttf'   => 'font/ttf',
			'otf'   => 'font/otf',
		];

		return isset($types[$ext]) ? $types[$ext] : 'font/woff2';
	}

	private function _requrieFiles(){
		$this->_requrieCommonFiles();
		$this->_requrieAdminFiles();
		$this->_requrieFrontFiles();
		
	}

	private function _isWoocommerceActive() {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once( ABSPATH . '/wp-admin/includes/plugin.php' );
		}
		if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
			$is_active = true;
		} else {
			$is_active = false;
		}
		return $is_active;
	}

	private function _requrieCommonFiles(){
		require_once LYMOS_THEME_DIR . '/lib/widgets/widgets.class.php';
		require_once LYMOS_THEME_DIR . '/lib/menu/menu.class.php';
		require_once LYMOS_THEME_DIR . '/lib/pro/pro.class.php';
		require_once LYMOS_THEME_DIR . '/lib/customize/customize.class.php';
		$this->_initCommonClass();
	}

	private function _requrieAdminFiles(){
		if(! is_admin()){
			return ;
		}
		require_once LYMOS_THEME_DIR . '/admin/nav.class.php';
		require_once LYMOS_THEME_DIR . '/admin/import.class.php';
		$this->_initAdminClass();
	}

	private function _requrieFrontFiles(){
		if(is_admin()){
			return ;
		}
		require_once LYMOS_THEME_DIR . '/lib/header/header.class.php';
		require_once LYMOS_THEME_DIR . '/lib/footer/footer.class.php';
		require_once LYMOS_THEME_DIR . '/lib/content/content.class.php';
		require_once LYMOS_THEME_DIR . '/lib/page/page.class.php';

		if($this->_isWoocommerceActive()){
			require_once LYMOS_THEME_DIR . '/lib/woocommerce/product.class.php';
			require_once LYMOS_THEME_DIR . '/lib/woocommerce/account.class.php';
		}
		$this->_initFrontClass();
	}

	private function _initFrontClass(){
		new lymosHeader;
		new lymosFooter($this->widget_class);
		new lymosContent;
		new lymosPage;
		if($this->_isWoocommerceActive()){
			new lymosProduct;
			new lymosAccount;
		}
	}

	private function _initAdminClass(){
		new lyhmeNav;
		new lyhmeImport;
	}

	private function _initCommonClass(){
		$this->widget_class = new lymosWidgets;
		new lymosMenu;
		new lymosPro;
		new lymosCustomize;
	}
}
new lymosTheme;
