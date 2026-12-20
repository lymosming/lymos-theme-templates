<?php
class lyhmeSystemInfo{

    public function show(){
        include LYMOS_THEME_DIR . '/admin/views/systeminfo.view.php';
        $view = new systeminfoView();
        $view->render();
    }
}