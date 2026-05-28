<?php
class lyhmeSettings{

    public function show(){
        include LYMOS_THEME_DIR . '/admin/views/settings.view.php';
        $view = new settingsView();
        $view->render();
    }
}