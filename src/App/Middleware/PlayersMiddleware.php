<?php

declare(strict_types=1);

namespace Bone\App\Middleware;

use Bone\App\Entity\Event;
use Bone\App\Entity\Player;
use Bone\Exception;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class PlayersMiddleware implements MiddlewareInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $event = $request->getAttribute(Event::class);
        $players = $this->entityManager->getRepository(Player::class)->findBy(['event' => $event]);
        $request = $request->withAttribute('players', $players);

        return $handler->handle($request);
    }
}
