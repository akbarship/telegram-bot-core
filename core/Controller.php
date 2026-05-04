<?php
class Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function load($model) {
        require_once APP_PATH . "/app/Models/{$model}.php";
        return new $model();
    }

    protected function service($service) {
        require_once APP_PATH . "/app/Services/{$service}.php";
        return new $service();
    }
}