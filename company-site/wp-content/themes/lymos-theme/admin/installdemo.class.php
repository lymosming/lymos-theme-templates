<?php
class lyhmeInstallDemo{

    public function show(){
        include LYMOS_THEME_DIR . '/admin/views/installdemo.view.php';
        $view = new installdemoView();
        $view->render();
    }
}