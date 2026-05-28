<?php
if ( ! defined( 'ABSPATH' ) ) exit;

global $wpdb;

// 当前主题信息
$theme = wp_get_theme();
$active_plugins = get_option('active_plugins');
$plugins = [];
foreach ($active_plugins as $plugin) {
    $plugin_data = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin);
    $plugins[] = $plugin_data;
}
?>

<div class="wrap lyhme-system-info">
    <div class="lyhme-header">
        <h1><?php _e('System Information', 'lymos-theme'); ?></h1>
        <button id="copy-system-info" class="button button-primary"><?php _e('📋 Copy System Info', 'lymos-theme'); ?></button>
    </div>

    <!-- WordPress Environment -->
    <div class="info-section">
        <h2><?php _e('WordPress Environment', 'lymos-theme'); ?></h2>
        <table>
            <tbody>
                <tr><th>Site URL</th><td><?php echo site_url(); ?></td></tr>
                <tr><th>Home URL</th><td><?php echo home_url(); ?></td></tr>
                <tr><th>WordPress Version</th><td><?php echo get_bloginfo('version'); ?></td></tr>
                <tr><th>Language</th><td><?php echo get_locale(); ?></td></tr>
                <tr><th>Multisite</th><td><?php echo is_multisite() ? 'Yes' : 'No'; ?></td></tr>
                <tr><th>WP Debug Mode</th><td><?php echo (defined('WP_DEBUG') && WP_DEBUG) ? 'Enabled' : 'Disabled'; ?></td></tr>
                <tr><th>Memory Limit</th><td><?php echo WP_MEMORY_LIMIT; ?></td></tr>
                <tr><th>Upload Max Filesize</th><td><?php echo ini_get('upload_max_filesize'); ?></td></tr>
                <tr><th>PHP Post Max Size</th><td><?php echo ini_get('post_max_size'); ?></td></tr>
            </tbody>
        </table>
    </div>

    <!-- Theme Information -->
    <div class="info-section">
        <h2><?php _e('Theme Information', 'lymos-theme'); ?></h2>
        <table>
            <tbody>
                <tr><th>Theme Name</th><td><?php echo $theme->get('Name'); ?></td></tr>
                <tr><th>Theme Version</th><td><?php echo $theme->get('Version'); ?></td></tr>
                <tr><th>Author</th><td><?php echo $theme->get('Author'); ?></td></tr>
                <tr><th>Theme URI</th><td><a href="<?php echo esc_url($theme->get('ThemeURI')); ?>" target="_blank"><?php echo $theme->get('ThemeURI'); ?></a></td></tr>
                <tr><th>Template</th><td><?php echo $theme->get_template(); ?></td></tr>
                <tr><th>Stylesheet Directory</th><td><?php echo get_stylesheet_directory(); ?></td></tr>
            </tbody>
        </table>
    </div>

    <!-- Server Environment -->
    <div class="info-section">
        <h2><?php _e('Server Environment', 'lymos-theme'); ?></h2>
        <table>
            <tbody>
                <tr><th>Server Software</th><td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td></tr>
                <tr><th>PHP Version</th><td><?php echo phpversion(); ?></td></tr>
                <tr><th>MySQL Version</th><td><?php echo $wpdb->db_version(); ?></td></tr>
                <tr><th>PHP Memory Limit</th><td><?php echo ini_get('memory_limit'); ?></td></tr>
                <tr><th>PHP Max Execution Time</th><td><?php echo ini_get('max_execution_time'); ?>s</td></tr>
                <tr><th>PHP Max Input Vars</th><td><?php echo ini_get('max_input_vars'); ?></td></tr>
                <tr><th>cURL Enabled</th><td><?php echo function_exists('curl_version') ? 'Yes' : 'No'; ?></td></tr>
                <tr><th>DOM Enabled</th><td><?php echo class_exists('DOMDocument') ? 'Yes' : 'No'; ?></td></tr>
            </tbody>
        </table>
    </div>

    <!-- Active Plugins -->
    <div class="info-section">
        <h2>
            <?php printf(__('Active Plugins (%d)', 'lymos-theme'), count($plugins)); ?>
        </h2>
        <table>
            <thead>
                <tr><th>Plugin</th><th>Version</th><th>Author</th></tr>
            </thead>
            <tbody>
                <?php foreach ($plugins as $plugin): ?>
                    <tr>
                        <td><?php echo esc_html($plugin['Name']); ?></td>
                        <td><?php echo esc_html($plugin['Version']); ?></td>
                        <td><?php echo wp_strip_all_tags($plugin['Author']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Hidden text for copying -->
<textarea id="system-info-text" style="display:none;"><?php
echo "### WordPress Environment ###\n";
echo "Site URL: " . site_url() . "\n";
echo "Home URL: " . home_url() . "\n";
echo "Version: " . get_bloginfo('version') . "\n";
echo "Language: " . get_locale() . "\n";
echo "Multisite: " . (is_multisite() ? 'Yes' : 'No') . "\n";
echo "WP Debug Mode: " . ((defined('WP_DEBUG') && WP_DEBUG) ? 'Enabled' : 'Disabled') . "\n";
echo "Memory Limit: " . WP_MEMORY_LIMIT . "\n\n";

echo "### Theme Information ###\n";
echo "Name: " . $theme->get('Name') . "\n";
echo "Version: " . $theme->get('Version') . "\n";
echo "Author: " . $theme->get('Author') . "\n";
echo "Template: " . $theme->get_template() . "\n\n";

echo "### Server Environment ###\n";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "\n";
echo "PHP Version: " . phpversion() . "\n";
echo "MySQL Version: " . $wpdb->db_version() . "\n";
echo "PHP Memory Limit: " . ini_get('memory_limit') . "\n";
echo "PHP Max Execution Time: " . ini_get('max_execution_time') . "s\n";
echo "PHP Max Input Vars: " . ini_get('max_input_vars') . "\n";
echo "cURL Enabled: " . (function_exists('curl_version') ? 'Yes' : 'No') . "\n\n";

echo "### Active Plugins (" . count($plugins) . ") ###\n";
foreach ($plugins as $plugin) {
    echo "- " . $plugin['Name'] . " (v" . $plugin['Version'] . ")\n";
}
?></textarea>

