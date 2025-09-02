<?php
class View {
    public function render($viewName, $data = []) {
        extract($data);
        require_once "../app/views/{$viewName}.php";
    }
}
