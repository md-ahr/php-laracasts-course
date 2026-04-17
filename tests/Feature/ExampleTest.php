<?php

use Core\Router;

it('registers application routes', function () {
    $router = new Router();
    require __DIR__ . '/../../routes.php';

    $routes = (new \ReflectionClass($router))
        ->getProperty('routes');
    $routes->setAccessible(true);

    expect($routes->getValue($router))->not->toBeEmpty();
});
