<?php

declare(strict_types=1);

namespace Bone\App\Middleware;

use Bone\App\Entity\Event;
use Bone\Exception;
use Bone\Server\Traits\HasSessionTrait;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class EventMiddleware implements MiddlewareInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $eventId = $request->getAttribute('eventId');
        $event = $this->entityManager->getRepository(Event::class)->find($eventId);

        if (!$event) {
            throw new Exception(Exception::LOST_AT_SEA, 404);
        }

        $request = $request->withAttribute(Event::class, $event);

        return $handler->handle($request);
    }
}
