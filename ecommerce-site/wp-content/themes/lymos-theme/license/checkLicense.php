<?php
namespace Lyhme\License;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once __DIR__ . '/licenseManager.php';
class checkLicense {

    public function check(){
        $license = new LicenseManager(LYMOS_THEME_SLUG, LYMOS_LICENSE_BASE);
        // debug  
        /*
        return [
                'status' => 'valid',
                'data' => []
            ];
            */
        if($license->isLicenseValid()){
            $licenseData = $license->getLicenseData();
            return [
                'status' => 'valid',
                'data' => $licenseData
            ];
        }else{
            return [
                'status' => 'invalid',
                'data' => []
            ];
        }
    }

    public function verify(){
        $license = new LicenseManager(LYMOS_THEME_SLUG, LYMOS_LICENSE_BASE);
        if($license->verifyLicenseValid()){
            $licenseData = $license->getLicenseData();
            return true;
        }else{
            return false;
        }
    }
}
