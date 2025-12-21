<?php

namespace Bone\App;

use Bone\App\Controller\IndexController;
use Bone\App\Controller\VenueController;
use Bone\Contracts\Container\EntityRegistrationInterface;
use Bone\Controller\Init;
use Bone\Router\Router;
use Bone\Router\RouterConfigInterface;
use Barnacle\RegistrationInterface;
use Barnacle\Container;
use Bone\User\Http\Middleware\SessionAuth;
use Bone\View\ViewRegistrationInterface;

class AppPackage implements RegistrationInterface, RouterConfigInterface, ViewRegistrationInterface, EntityRegistrationInterface
{
    public function addToContainer(Container $c): void
    {
        $c[IndexController::class] = $c->factory(function (Container $c) {
            $controller = new IndexController();

            return Init::controller($controller, $c);
        });

        $c[VenueController::class] = $c->factory(function (Container $c) {
            $controller = new VenueController();

            return Init::controller($controller, $c);
        });
    }

    public function addViews(): array
    {
        return [
            'app' => __DIR__ . '/View/index',
            'error' => __DIR__ . '/View/error',
            'layouts' => __DIR__ . '/View/layouts',
            'venues' => __DIR__ . '/View/venues',
        ];
    }

    public function addViewExtensions(Container $c): array
    {
        return [];
    }

    public function addRoutes(Container $c, Router $router): Router
    {
        $sessionAuth = $c->get(SessionAuth::class);
        $router->map('GET', '/', [IndexController::class, 'index']);
        $router->map('GET', '/admin/venues', [VenueController::class, 'index'])->middleware($sessionAuth);

        return $router;
    }

    public function getEntityPath(): string
    {
        return __DIR__ . '/Entity';
    }
}
