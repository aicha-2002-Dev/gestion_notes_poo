<?php

class Routeur
{
    private array $routes = [
        '/' => [
            'controller' => 'ControllerEvaluation',
            'action' => 'connexion'
        ],

        '/saisieNote' => [
            'controller' => 'ControllerEvaluation',
            'action' => 'enregistrerNote'
        ]
    ];

    public function run(): void
    {
        $uri = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $route = $this->routes[$uri] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo "Page not found";
            return;
        }

        $this->executeRoute($route);
    }

    private function executeRoute(array $route): void
    {
        $controller = $route['controller'];
        $action = $route['action'];

        $controllerFile =
            dirname(__DIR__) .
            "/controllers/" .
            $controller .
            ".php";

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found";
            return;
        }

        require_once $controllerFile;

        $controllerObject = new $controller();

        if (!method_exists($controllerObject, $action)) {
            http_response_code(404);
            echo "Action not found";
            return;
        }

        $controllerObject->$action();
    }
}