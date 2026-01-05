<?php

function route()
{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    // Remove trailing slash (except root)
    if ($uri !== '/' && str_ends_with($uri, '/')) {
        $uri = rtrim($uri, '/');
    }

    $routes = [
        'GET' => [
            '/' => ['HomeController', 'index'],
            '/dashboard' => ['DashboardController', 'index'],
            '/login' => ['AuthController', 'loginForm'],
                '/founders' => ['FounderController', 'index'],
    '/founders/create' => ['FounderController', 'createForm'],
    '/founders/edit' => ['FounderController', 'editForm'],
      '/expenses' => ['ExpenseController', 'index'],
    '/expenses/create' => ['ExpenseController', 'createForm'],
    '/expenses/edit' => ['ExpenseController', 'editForm'],

        ],
        'POST' => [
            '/login' => ['AuthController', 'login'],
            '/logout' => ['AuthController', 'logout'],
                '/founders/create' => ['FounderController', 'create'],
    '/founders/edit' => ['FounderController', 'edit'],
        '/expenses/create' => ['ExpenseController', 'create'],
    '/expenses/edit' => ['ExpenseController', 'edit'],
    '/expenses/delete' => ['ExpenseController', 'delete'],

        ]
    ];

    if (!isset($routes[$method][$uri])) {
        http_response_code(404);
        echo "404 - Page not found";
        return;
    }

    [$controller, $action] = $routes[$method][$uri];

    $controllerFile = __DIR__ . '/../Controllers/' . $controller . '.php';

    if (!file_exists($controllerFile)) {
        http_response_code(500);
        echo "Controller not found";
        return;
    }

    require_once $controllerFile;

    $controllerInstance = new $controller;

    if (!method_exists($controllerInstance, $action)) {
        http_response_code(500);
        echo "Method not found";
        return;
    }

    call_user_func([$controllerInstance, $action]);
}
