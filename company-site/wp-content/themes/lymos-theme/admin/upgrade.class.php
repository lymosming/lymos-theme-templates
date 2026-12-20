<?php
class lyhmeUpgrade{

    public function show(){
        include LYMOS_THEME_DIR . '/admin/views/upgrade.view.php';
        $view = new upgradeView();
        $view->render();
    }
}