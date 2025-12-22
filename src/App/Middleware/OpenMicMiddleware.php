<?php

declare(strict_types=1);

namespace Bone\App\Middleware;

use Bone\App\Entity\OpenMic;
use Doctrine\ORM\EntityManagerInterface;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class OpenMicMiddleware implements MiddlewareInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $slug = $request->getAttribute('slug');
        $openMic = $this->entityManager->getRepository(OpenMic::class)->findOneBy(['urlSlug' => $slug]);

        if (!$openMic) {
            return new RedirectResponse('/not-found');
        }

        $request = $request->withAttribute(OpenMic::class, $openMic);

        return $handler->handle($request);
    }
}
