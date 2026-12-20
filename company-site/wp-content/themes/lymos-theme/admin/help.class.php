<?php
class lyhmeHelp{

    public function show(){
        include LYMOS_THEME_DIR . '/admin/views/help.view.php';
        $view = new helpView();
        $view->render();
    }
}