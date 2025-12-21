<?php

namespace Bone\App;

use Bone\App\Controller\IndexController;
use Bone\Contracts\Container\EntityRegistrationInterface;
use Bone\Controller\Init;
use Bone\Router\Router;
use Bone\Router\RouterConfigInterface;
use Barnacle\RegistrationInterface;
use Barnacle\Container;
use Bone\View\ViewRegistrationInterface;

class AppPackage implements RegistrationInterface, RouterConfigInterface, ViewRegistrationInterface, EntityRegistrationInterface
{
    public function addToContainer(Container $c): void
    {
        $c[IndexController::class] = $c->factory(function (Container $c) {
            $controller = new IndexController();

            return Init::controller($controller, $c);
        });
    }

    public function addViews(): array
    {
        return [
            'app' => __DIR__ . '/View/index',
            'error' => __DIR__ . '/View/error',
            'layouts' => __DIR__ . '/View/layouts',
        ];
    }

    public function addViewExtensions(Container $c): array
    {
        return [];
    }

    public function addRoutes(Container $c, Router $router): Router
    {
        $router->map('GET', '/', [IndexController::class, 'index']);

        return $router;
    }

    public function getEntityPath(): string
    {
        return __DIR__ . '/Entity';
    }
}
