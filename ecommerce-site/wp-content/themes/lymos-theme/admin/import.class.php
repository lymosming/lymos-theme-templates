<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class lyhmeImport {

    public function __construct() {
        $this->_init();
    }

    private function _init() {
        $this->_addHooks();
    }

    private function _addHooks() {
        add_action('wp_ajax_lyhme_import_demo', array($this, 'import'));
    }

    public function import() {
        if ( ! current_user_can('manage_options') ) {
            wp_send_json_error(__('You do not have permission to perform this action.', 'lymos-theme'));
        }

        $theme_demo_name = isset($_POST['theme_demo_name']) ? sanitize_text_field($_POST['theme_demo_name']) : '';
        if ( empty($theme_demo_name) ) {
            wp_send_json_error(__('Demo name is required.', 'lymos-theme'));
        }

        $demo_file = get_template_directory() . '/template-data/rss/' . $theme_demo_name . '/' . $theme_demo_name . '.xml';
        if ( ! file_exists($demo_file) ) {
            wp_send_json_error(__('Demo file not found.', 'lymos-theme'));
        }

        // 确保 WP_Import 类存在
        if ( ! class_exists('WP_Importer') ) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-importer.php';
        }

        if ( ! class_exists('WP_Import') ) {
            // 如果用户没安装插件，可以内置导入器类
            $importer_path = get_template_directory() . '/lib/importer/import.class.php';
            if ( file_exists($importer_path) ) {
                require_once get_template_directory() . '/lib/importer/parser.class.php';
                require_once $importer_path;
            } else {
                wp_send_json_error(__('WordPress Importer not found. Please install the "WordPress Importer" plugin.', 'lymos-theme'));
            }
        }

        // 关闭输出缓存（防止导入时输出干扰 AJAX）
        ob_start();

        $importer = new Lyhme_WP_Import();
        $importer->fetch_attachments = true; // 自动下载图片
        $importer->import($demo_file);

        ob_end_clean();

        wp_send_json_success(__('Demo imported successfully using Lyhme_WP_Import.', 'lymos-theme'));
    }
}
