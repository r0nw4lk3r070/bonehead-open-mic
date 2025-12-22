<?php

declare(strict_types=1);

namespace Bone\App\Middleware;

use Bone\Http\Response;
use Bone\Paseto\PasetoService;
use Bone\Server\Traits\HasSessionTrait;
use Del\Service\UserService;
use Del\SessionManager;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class OptionalUserMiddleware implements MiddlewareInterface
{
    use HasSessionTrait;
    public function __construct(
        SessionManager $sessionManager,
        private UserService $userService,
        private PasetoService $pasetoService,
        private string $redirectUrl = '/user/home')
    {
        $this->setSession($sessionManager);
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $user = null;
        $cookies = $request->getCookieParams();
        $id = $this->getSession()->get('user');

        if (!$id && isset($cookies['resu'])) {
            $string = $cookies['resu'];

            try {
                $token = $this->pasetoService->decryptToken($string);
                $id = $token->getClaims()['user'];
                $this->getSession()->set('user', $id);
            } catch (\Exception $e) {
                return new RedirectResponse($this->redirectUrl);
            }
        }

        if ($id) {
            $user = $this->userService->findUserById($id);
            $request = $request->withAttribute('user', $user);
        }

        $response = $handler->handle($request);

        if ($response instanceof Response && $user) {
            $response->setAttribute('user', $user);
            $person = $user->getPerson();
            $person = $this->userService->getPersonService()->toArray($person);
            $userArray = $this->userService->toArray($user);
            $userArray['person'] = $person;
            $response = $response->withHeader('user', json_encode($userArray));
        }

        return $response;
    }
}
