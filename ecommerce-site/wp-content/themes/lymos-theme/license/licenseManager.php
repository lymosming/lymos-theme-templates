<?php

namespace Lyhme\License;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class LicenseManager
{
    protected $licenseKey;
    protected $licenseData;
    protected $pluginSlug;
    protected $remoteUrl;
    protected $licenseFile;
    protected $cacheTimeout = 12 * HOUR_IN_SECONDS;

    public function __construct($pluginSlug, $remoteUrl)
    {
        $this->pluginSlug = $pluginSlug;
        $this->remoteUrl = rtrim($remoteUrl, '/');
       // $this->licenseFile = plugin_dir_path(__FILE__) . 'license_data.json';

        $this->licenseKey = get_option("{$pluginSlug}_license_key", '');
        $this->licenseData = get_option("{$pluginSlug}_license_data", array());
    }

    public function verifyLicense($force = false)
    {
        $license = $this->licenseKey; 
        $response = wp_remote_post("{$this->remoteUrl}/api/verify/license", [
            'body' => [
                'license' => $license,
                'website' => $_SERVER['SERVER_NAME'],
                'soft_name' => LYMOS_THEME_NAME,
                'version' => $this->getPluginVersion(),
            ],
            'timeout' => 10,
        ]);

        if (is_wp_error($response)) {
            return false;
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);
error_log(print_r($data, true) . "\r\n", 3, 'e:/www/debug.log');

        if (!empty($data['success']) && $data['success']) {
            set_transient("{$this->pluginSlug}_license_status", true, $this->cacheTimeout);
            /**
             * $data['code'] = '';
             */
            $this->saveLicenseData($data);
            return true;
        }

        set_transient("{$this->pluginSlug}_license_status", false, $this->cacheTimeout);
        throw new \Error($data['message'] ?? 'License is invalid');
    }

    public function checkLicense($force = false)
    {
        $cached = get_transient("{$this->pluginSlug}_license_status");

        if ($cached && !$force) {
            return $cached;
        }

        $response = wp_remote_post("{$this->remoteUrl}/api/check/license", [
            'body' => [
                'website' => $_SERVER['SERVER_NAME'],
                'soft_name' => LYMOS_THEME_NAME,
                'version' => $this->getPluginVersion(),
            ],
            'timeout' => 10,
        ]);


        if (is_wp_error($response)) {
            return false;
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (!empty($data['success']) && $data['success'] == 1) {
            set_transient("{$this->pluginSlug}_license_status", true, $this->cacheTimeout);
            /**
             * $data['code'] = '';
             */
            $this->saveLicenseData($data);
            return true;
        }

        set_transient("{$this->pluginSlug}_license_status", false, $this->cacheTimeout);
        return false;
    }

    protected function getPluginVersion()
    {
        
        $data = wp_get_theme();

        return $data->version ?? '0.0.0';
    }

    protected function saveLicenseData($data)
    {
        // file_put_contents($this->licenseFile, json_encode($data));
        update_option("{$this->pluginSlug}_license_data", json_encode($data));
    }

    public function verifyLicenseValid()
    {
        return $this->verifyLicense();
    }

    public function isLicenseValid()
    {
        return $this->checkLicense();
    }

    public function getLicenseData()
    {
        $data = get_option("{$this->pluginSlug}_license_data");

        if (! $data) {
            return null;
        }
        return json_decode($data, true);
    }

    public function setLicenseKey($key)
    {
        $this->licenseKey = $key;
        update_option("{$this->pluginSlug}_license_key", $key);
        delete_transient("{$this->pluginSlug}_license_status");
    }
}
