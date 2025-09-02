<?php
class Controller {
    protected $view;

    public function __construct($view) {
        $this->view = $view;
    }

    public function render($viewName, $data = []) {
        $this->view->render($viewName, $data);
    }
}
