<?php
class lyhmeNav{

    public $install_demo;
    public $system_info;
    public $upgrade;
    public $help;
    public $settings;

    public function __construct(){
        $this->_init();
    }

    private function _init(){
        $this->_addHooks();
        require_once LYMOS_THEME_DIR . '/admin/installdemo.class.php';
        require_once LYMOS_THEME_DIR . '/admin/systeminfo.class.php';
        require_once LYMOS_THEME_DIR . '/admin/upgrade.class.php';
        require_once LYMOS_THEME_DIR . '/admin/help.class.php';
        require_once LYMOS_THEME_DIR . '/admin/settings.class.php';

        $this->install_demo = new lyhmeInstallDemo();
        $this->system_info = new lyhmeSystemInfo();
        $this->upgrade = new lyhmeUpgrade();
        $this->help = new lyhmeHelp();
        $this->settings = new lyhmeSettings();
    }

    private function _addHooks(){
        add_action('admin_menu', array($this, 'registerMenu'), 99);
    }

    public function registerMenu() {
    	
		add_menu_page(__( 'Lymos theme', 'lymostheme' ), __( 'Lymos theme', 'lymostheme' ), 'edit_posts', 'lyhme_setting', [$this->settings, 'show'], get_template_directory_uri() . '/assets/images/nav-icon.svg', 4);
        add_submenu_page('lyhme_setting', __( 'Settings', 'lymostheme' ), __( 'Settings', 'lymostheme' ), 'edit_posts', 'lyhme_setting', [$this->settings, 'show']);
        add_submenu_page('lyhme_setting', __( 'Install Demo', 'lymostheme' ), __( 'Install Demo', 'lymostheme' ), 'edit_posts', 'lyhme_install_demo', [$this->install_demo, 'show']);
        add_submenu_page('lyhme_setting', __( 'System Info', 'lymostheme' ), __( 'System Info', 'lymostheme' ), 'edit_posts', 'lyhme_system_info', [$this->system_info, 'show']);
        add_submenu_page('lyhme_setting', __( 'Upgrade &#x2190;', 'lymostheme' ), __( 'Upgrade', 'lymostheme' ), 'edit_posts', 'lyhme_upgrade', [$this->upgrade, 'show']);
        add_submenu_page('lyhme_setting', __( 'Help', 'lymostheme' ), __( 'Help', 'lymostheme' ), 'edit_posts', 'lyhme_help', [$this->help, 'show']);
		
	}
}