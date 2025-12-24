<?php

declare(strict_types=1);

namespace Bone\App\Middleware;

use Bone\App\Entity\OpenMic;
use Bone\Server\Traits\HasSessionTrait;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class OptionalAdminMiddleware implements MiddlewareInterface
{
    use HasSessionTrait;

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $openMic = $request->getAttribute(OpenMic::class);
        $user = $request->getAttribute('user');

        if ($user && $user->getId() === $openMic->getUser()->getId()) {
            $request = $request->withAttribute('admin', $user);
        }

        return $handler->handle($request);
    }
}
