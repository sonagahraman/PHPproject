<?php
function router_init(): array {
    return [];
}

function router_add(
    array &$router,
    string $http_method,
    string $http_uri,
    callable $controller
): void {
    $router[] = [
        'method' => $http_method,
        'uri' => $http_uri,
        'controller' => $controller
    ];
}

function run(array $router): void {
    foreach ($router as $route) {
        if (
            $_SERVER['REQUEST_URI'] === $route['uri'] &&
            $_SERVER['REQUEST_METHOD'] === $route['method']
        ) {
            $route['controller']();
            return;
        }
    }

    echo "404 Not Found";
}
