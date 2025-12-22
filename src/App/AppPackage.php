<?php

namespace Bone\App;

use Bone\Address\Service\AddressService;
use Bone\App\Controller\IndexController;
use Bone\App\Controller\OpenMicAdminController;
use Bone\App\Controller\OpenMicController;
use Bone\App\Middleware\OpenMicAdminMiddleware;
use Bone\App\Middleware\OpenMicMiddleware;
use Bone\App\Middleware\OptionalUserMiddleware;
use Bone\App\Service\OpenMicService;
use Bone\App\Service\VenueService;
use Bone\App\View\Extension\GoogleMap;
use Bone\App\View\Extension\LoginNav;
use Bone\Contracts\Container\EntityRegistrationInterface;
use Bone\Controller\Init;
use Bone\Paseto\PasetoService;
use Bone\Router\Router;
use Bone\Router\RouterConfigInterface;
use Barnacle\RegistrationInterface;
use Barnacle\Container;
use Bone\User\Http\Middleware\SessionAuth;
use Bone\View\ViewRegistrationInterface;
use Del\Service\UserService;
use Del\SessionManager;
use Doctrine\ORM\EntityManagerInterface;
use League\Route\RouteGroup;

class AppPackage implements RegistrationInterface, RouterConfigInterface, ViewRegistrationInterface, EntityRegistrationInterface
{
    public function addToContainer(Container $c): void
    {
        $c[IndexController::class] = $c->factory(function (Container $c) {
            $controller = new IndexController();

            return Init::controller($controller, $c);
        });

        $c[VenueService::class] = $c->factory(function (Container $c) {
            $em = $c->get(EntityManagerInterface::class);

            return new VenueService($em);
        });

        $c[OpenMicService::class] = $c->factory(function (Container $c) {
            $em = $c->get(EntityManagerInterface::class);
            $addressService  = $c->get(AddressService::class);

            return new OpenMicService($em, $addressService);
        });

        $c[OpenMicAdminController::class] = $c->factory(function (Container $c) {
            $openMicService = $c->get(OpenMicService::class);
            $controller = new OpenMicAdminController($openMicService);

            return Init::controller($controller, $c);
        });

        $c[OpenMicController::class] = $c->factory(function (Container $c) {
            $openMicService = $c->get(OpenMicService::class);
            $controller = new OpenMicController($openMicService);

            return Init::controller($controller, $c);
        });

        $c[OptionalUserMiddleware::class] = $c->factory(function (Container $c) {
            $session = $c->get(SessionManager::class);
            $userService = $c->get(UserService::class);
            $pasetoService = $c->get(PasetoService::class);

            return new OptionalUserMiddleware($session, $userService, $pasetoService);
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
        $em = $c->get(EntityManagerInterface::class);
        $loginNav = new LoginNav($em);
        $googleMap = new GoogleMap();

        return [$loginNav, $googleMap];
    }

    public function addRoutes(Container $c, Router $router): Router
    {
        $em = $c->get(EntityManagerInterface::class);
        $openMic = new OpenMicMiddleware($em);
        $openMicAdmin = new OpenMicAdminMiddleware($em);
        $sessionAuth = $c->get(SessionAuth::class);
        $optionalUser = $c->get(OptionalUserMiddleware::class);
        $router->map('GET', '/', [IndexController::class, 'index']);
        $router->map('GET', '/search', [IndexController::class, 'search']);
        $router->map('GET', '/my-open-mics', [OpenMicAdminController::class, 'index'])->middleware($sessionAuth);
        $router->map('GET', '/open-mic/create', [OpenMicAdminController::class, 'create'])->middleware($sessionAuth);
        $router->map('POST', '/open-mic/create', [OpenMicAdminController::class, 'create'])->middleware($sessionAuth);
        $router->map('GET', '/open-mic/{slug}', [OpenMicController::class, 'openMicProfile'])->middlewares([$openMic, $optionalUser]);

        $router->group('/open-mic/{slug}/admin', function (RouteGroup $route) {
            $route->map('GET', '/', [OpenMicAdminController::class, 'admin']);
        })->middlewares([$sessionAuth, $openMic, $openMicAdmin]);

        return $router;
    }

    public function getEntityPath(): string
    {
        return __DIR__ . '/Entity';
    }
}
