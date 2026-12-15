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
        add_action('wp_ajax_lyhme_demo_dependencies', array($this, 'demo_dependencies'));
        add_action('wp_ajax_lyhme_import_progress', array($this, 'import_progress'));
    }

    public function import() {
        $this->verify_ajax_request();

        $theme_demo_name = isset($_POST['theme_demo_name']) ? sanitize_key($_POST['theme_demo_name']) : '';
        if ( empty($theme_demo_name) ) {
            wp_send_json_error(__('Demo name is required.', 'lymos-theme'));
        }

        $progress_token = $this->get_progress_token();
        if ( is_wp_error($progress_token) ) {
            wp_send_json_error(array('message' => $progress_token->get_error_message()));
        }

        $allow_insecure_ssl = isset($_POST['allow_insecure_ssl']) && is_string($_POST['allow_insecure_ssl'])
            && '1' === sanitize_text_field(wp_unslash($_POST['allow_insecure_ssl']));

        $demo_file = get_template_directory() . '/template-data/rss/' . $theme_demo_name . '/' . $theme_demo_name . '.xml';
        if ( ! file_exists($demo_file) ) {
            wp_send_json_error(__('Demo file not found.', 'lymos-theme'));
        }

        if ( ! class_exists('WP_Importer') ) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-importer.php';
        }

        if ( ! class_exists('Lyhme_WP_Import') ) {
            $importer_path = get_template_directory() . '/lib/importer/import.class.php';
            if ( file_exists($importer_path) ) {
                require_once get_template_directory() . '/lib/importer/parser.class.php';
                require_once $importer_path;
            } else {
                wp_send_json_error(__('WordPress Importer not found. Please install the "WordPress Importer" plugin.', 'lymos-theme'));
            }
        }

        ob_start();

        $progress_key = $this->get_progress_key($progress_token);
        set_transient($progress_key, array(
            'progress' => 3,
            'message'  => __('Preparing the import...', 'lymos-theme'),
        ), HOUR_IN_SECONDS);

        $importer = new Lyhme_WP_Import();
        $importer->fetch_attachments = true;
        $importer->allow_insecure_ssl = $allow_insecure_ssl;
        $importer->progress_callback = function ($current, $total) use ($progress_key) {
            $progress = $total > 0 ? min(95, 5 + (int) floor($current / $total * 90)) : 95;
            set_transient($progress_key, array(
                'progress' => $progress,
                'message'  => sprintf(
                    __('Importing content (%1$d of %2$d)...', 'lymos-theme'),
                    $current,
                    $total
                ),
            ), HOUR_IN_SECONDS);
        };
        $importer->import($demo_file);

        ob_end_clean();

        set_transient($progress_key, array(
            'progress' => 100,
            'message'  => __('Import complete.', 'lymos-theme'),
        ), HOUR_IN_SECONDS);

        $warnings = array_values(array_unique($importer->errors));
        $message = $warnings
            ? sprintf(__('Demo import completed with %d warning(s).', 'lymos-theme'), count($warnings))
            : __('Demo imported successfully.', 'lymos-theme');

        wp_send_json_success(array(
            'message'       => $message,
            'partial'       => ! empty($warnings),
            'warnings'      => array_slice($warnings, 0, 10),
            'warning_count' => count($warnings),
        ));
    }

    public function demo_dependencies() {
        $this->verify_ajax_request();

        $theme_demo_name = isset($_POST['theme_demo_name']) ? sanitize_key($_POST['theme_demo_name']) : '';
        $dependencies = $this->get_demo_dependencies($theme_demo_name);
        if ( is_wp_error($dependencies) ) {
            wp_send_json_error(array('message' => $dependencies->get_error_message()));
        }

        $mode = isset($_POST['mode']) && is_string($_POST['mode'])
            ? sanitize_key(wp_unslash($_POST['mode']))
            : 'check';

        if ( 'prepare' === $mode ) {
            $requested_plugins = isset($_POST['plugins']) ? wp_unslash($_POST['plugins']) : array();
            if ( ! is_array($requested_plugins) ) {
                wp_send_json_error(array('message' => __('Invalid plugin selection.', 'lymos-theme')));
            }

            $available_slugs = array_keys($dependencies);
            foreach ($requested_plugins as $plugin_slug) {
                if ( ! is_string($plugin_slug) || ! in_array(sanitize_key($plugin_slug), $available_slugs, true) ) {
                    wp_send_json_error(array('message' => __('Invalid plugin selection.', 'lymos-theme')));
                }

                $plugin_slug = sanitize_key($plugin_slug);
                $result = $this->install_and_activate_dependency($dependencies[$plugin_slug]);
                if ( is_wp_error($result) ) {
                    wp_send_json_error(array(
                        'message' => sprintf(
                            __('Could not prepare %1$s: %2$s', 'lymos-theme'),
                            $dependencies[$plugin_slug]['name'],
                            $result->get_error_message()
                        ),
                    ));
                }
            }
        } elseif ( 'check' !== $mode ) {
            wp_send_json_error(array('message' => __('Invalid dependency operation.', 'lymos-theme')));
        }

        wp_send_json_success(array(
            'plugins' => $this->get_dependency_statuses($dependencies),
        ));
    }

    public function import_progress() {
        $this->verify_ajax_request();

        $progress_token = $this->get_progress_token();
        if ( is_wp_error($progress_token) ) {
            wp_send_json_error(array('message' => $progress_token->get_error_message()));
        }

        $progress = get_transient($this->get_progress_key($progress_token));
        if ( false === $progress ) {
            $progress = array(
                'progress' => 0,
                'message'  => __('Waiting for import to start...', 'lymos-theme'),
            );
        }

        wp_send_json_success($progress);
    }

    private function verify_ajax_request() {
        if ( ! current_user_can('manage_options') ) {
            wp_send_json_error(array('message' => __('You do not have permission to perform this action.', 'lymos-theme')));
        }

        check_ajax_referer('lymostheme_demo_nonce', 'nonce');
    }

    private function get_demo_dependencies($theme_demo_name) {
        $plugins = array(
            'woocommerce' => array(
                'slug'        => 'woocommerce',
                'plugin_file' => 'woocommerce/woocommerce.php',
                'name'        => 'WooCommerce',
            ),
            'elementor' => array(
                'slug'        => 'elementor',
                'plugin_file' => 'elementor/elementor.php',
                'name'        => 'Elementor',
            ),
        );
        $demo_plugins = array(
            'ecommerce-site' => array('woocommerce', 'elementor'),
            'blog-site'      => array('elementor'),
            'company-site'   => array('elementor'),
        );

        if ( ! isset($demo_plugins[$theme_demo_name]) ) {
            return new WP_Error('unknown_demo', __('Unknown demo selected.', 'lymos-theme'));
        }

        return array_intersect_key($plugins, array_flip($demo_plugins[$theme_demo_name]));
    }

    private function get_dependency_statuses($dependencies) {
        if ( ! function_exists('is_plugin_active') ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $statuses = array();
        foreach ($dependencies as $dependency) {
            $plugin_path = WP_PLUGIN_DIR . '/' . $dependency['plugin_file'];
            $installed = file_exists($plugin_path);
            $statuses[] = array(
                'slug'      => $dependency['slug'],
                'name'      => $dependency['name'],
                'installed' => $installed,
                'active'    => $installed && is_plugin_active($dependency['plugin_file']),
            );
        }

        return $statuses;
    }

    private function install_and_activate_dependency($dependency) {
        if ( ! function_exists('is_plugin_active') ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        if ( ! current_user_can('activate_plugins') ) {
            return new WP_Error('cannot_activate_plugins', __('You are not allowed to activate plugins.', 'lymos-theme'));
        }

        $plugin_path = WP_PLUGIN_DIR . '/' . $dependency['plugin_file'];
        if ( ! file_exists($plugin_path) ) {
            if ( ! current_user_can('install_plugins') ) {
                return new WP_Error('cannot_install_plugins', __('You are not allowed to install plugins.', 'lymos-theme'));
            }

            require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
            require_once ABSPATH . 'wp-admin/includes/plugin-install.php';

            $api = plugins_api('plugin_information', array(
                'slug'   => $dependency['slug'],
                'fields' => array('sections' => false),
            ));
            if ( is_wp_error($api) ) {
                return $api;
            }
            if ( empty($api->download_link) ) {
                return new WP_Error('plugin_download_missing', __('The plugin download is unavailable.', 'lymos-theme'));
            }

            $skin = new WP_Ajax_Upgrader_Skin();
            $upgrader = new Plugin_Upgrader($skin);

            ob_start();
            $result = $upgrader->install($api->download_link);
            ob_end_clean();

            if ( is_wp_error($result) ) {
                return $result;
            }
            if ( is_wp_error($skin->result) ) {
                return $skin->result;
            }
            if ( $skin->get_errors()->has_errors() ) {
                $messages = $skin->get_error_messages();
                return new WP_Error(
                    'plugin_install_failed',
                    is_array($messages) ? implode(' ', $messages) : (string) $messages
                );
            }
            if ( null === $result ) {
                return new WP_Error(
                    'plugin_filesystem_error',
                    __('Unable to connect to the filesystem. Please confirm your credentials.', 'lymos-theme')
                );
            }
            if ( ! $result || ! file_exists($plugin_path) ) {
                return new WP_Error('plugin_install_failed', __('The plugin could not be installed.', 'lymos-theme'));
            }
        }

        if ( ! function_exists('is_plugin_active') ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        if ( ! is_plugin_active($dependency['plugin_file']) ) {
            $activation_result = activate_plugin($dependency['plugin_file']);
            if ( is_wp_error($activation_result) ) {
                return $activation_result;
            }
        }

        return true;
    }

    private function get_progress_token() {
        if ( ! isset($_POST['progress_token']) || ! is_string($_POST['progress_token']) ) {
            return new WP_Error('invalid_progress_token', __('Invalid import progress token.', 'lymos-theme'));
        }

        $token = sanitize_text_field(wp_unslash($_POST['progress_token']));
        if ( ! preg_match('/\A[a-f0-9]{32}\z/i', $token) ) {
            return new WP_Error('invalid_progress_token', __('Invalid import progress token.', 'lymos-theme'));
        }

        return strtolower($token);
    }

    private function get_progress_key($token) {
        return sprintf('lyhme_import_%d_%s', get_current_user_id(), $token);
    }
}
