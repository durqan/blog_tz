<?php
class BaseController {
    protected $smarty;
    
    public function __construct($smarty) {
        $this->smarty = $smarty;
    }
    
    protected function render($template, $data = []) {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }
}
