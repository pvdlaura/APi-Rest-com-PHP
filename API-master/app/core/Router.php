<?php

class Router {

    public static function route() {

        $url = $_GET['url'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'];

        $url = explode('/', trim($url, '/'));

        if ($url[0] == 'julia') {

            require_once __DIR__ . '/../controllers/PessoaController.php';
            $controller = new PessoaController();

            if ($method == 'GET' && !isset($url[1])) {
                $controller->get();
            }

            elseif ($method == 'GET' && isset($url[1])) {
                $controller->getOne($url[1]);
            }

            elseif ($method == 'POST') {
                $controller->post();
            }

            elseif ($method == 'PUT' && isset($url[1])) {
                $controller->put($url[1]);
            }

            elseif ($method == 'DELETE' && isset($url[1])) {
                $controller->delete($url[1]);
            }
        }
    }
}