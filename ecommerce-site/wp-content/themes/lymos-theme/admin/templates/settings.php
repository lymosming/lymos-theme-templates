<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// 保存设置
if ( isset($_POST['lymostheme_save_settings']) && check_admin_referer('lymostheme_save_settings_nonce') ) {
    $options = [
        'lymostheme_load_google_fonts_locally' => isset($_POST['load_google_fonts_locally']) ? '1' : '0',
        'lymostheme_disable_emojis'            => isset($_POST['disable_emojis']) ? '1' : '0',
        'lymostheme_enable_preload_fonts'      => isset($_POST['enable_preload_fonts']) ? '1' : '0',
    ];

    foreach ($options as $key => $value) {
        update_option($key, $value);
    }

    echo '<div class="updated notice"><p>' . __('Settings saved.', 'lymos-theme') . '</p></div>';
}

// 读取当前设置
$load_google_fonts_locally = get_option('lymostheme_load_google_fonts_locally', '0');
$disable_emojis            = get_option('lymostheme_disable_emojis', '0');
$enable_preload_fonts      = get_option('lymostheme_enable_preload_fonts', '0');
?>

<div class="wrap lyhme-settings">
    <h1 class="lyhme-title"><?php _e('Theme Settings', 'lymos-theme'); ?></h1>

    <form method="post" action="">
        <?php wp_nonce_field('lymostheme_save_settings_nonce'); ?>

        <!-- Load Google Fonts Locally -->
        <div class="setting-item">
            <div class="setting-header">
                <div class="setting-text">
                    <h2><?php _e('Load Google Fonts Locally', 'lymos-theme'); ?></h2>
                    <p><?php _e('Enable this option to download Google fonts and save them on your server. This can be great for improving speed of your website and to comply with GDPR laws.', 'lymos-theme'); ?></p>
                </div>
                <label class="lyhme-switch">
                    <input type="checkbox" name="load_google_fonts_locally" value="1" <?php checked($load_google_fonts_locally, '1'); ?>>
                    <span class="lyhme-slider"></span>
                </label>
            </div>
        </div>

        <!-- Disable Emojis -->
        <div class="setting-item">
            <div class="setting-header">
                <div class="setting-text">
                    <h2><?php _e('Disable Emojis', 'lymos-theme'); ?></h2>
                    <p><?php _e('Removes the default WordPress emoji scripts and styles to reduce HTTP requests and improve performance.', 'lymos-theme'); ?></p>
                </div>
                <label class="lyhme-switch">
                    <input type="checkbox" name="disable_emojis" value="1" <?php checked($disable_emojis, '1'); ?>>
                    <span class="lyhme-slider"></span>
                </label>
            </div>
        </div>

        <!-- Enable Preload Fonts -->
        <div class="setting-item">
            <div class="setting-header">
                <div class="setting-text">
                    <h2><?php _e('Enable Preload Fonts', 'lymos-theme'); ?></h2>
                    <p><?php _e('Adds preload tags for critical fonts to improve performance and reduce layout shift (CLS).', 'lymos-theme'); ?></p>
                </div>
                <label class="lyhme-switch">
                    <input type="checkbox" name="enable_preload_fonts" value="1" <?php checked($enable_preload_fonts, '1'); ?>>
                    <span class="lyhme-slider"></span>
                </label>
            </div>
        </div>

        <!-- Save -->
        <p>
            <button type="submit" name="lymostheme_save_settings" class="button button-primary lyhme-save-btn">
                <?php _e('Save Changes', 'lymos-theme'); ?>
            </button>
        </p>
    </form>
</div>
