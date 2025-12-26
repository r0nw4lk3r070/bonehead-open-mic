<?php

declare(strict_types=1);

namespace Bone\App\Controller;

use Bone\App\Entity\Event;
use Bone\App\Entity\OpenMic;
use Bone\App\Service\OpenMicService;
use Bone\BoneDoctrine\EntityManagerAwareInterface;
use Bone\BoneDoctrine\Traits\HasEntityManagerTrait;
use Bone\Controller\Controller;
use Bone\Exception;
use Bone\Http\Response\HtmlResponse;
use DateTime;
use DateTimeZone;
use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class OpenMicController extends Controller implements EntityManagerAwareInterface
{
    use HasEntityManagerTrait;

    public function __construct(
        private OpenMicService $openMicService
    ) {}

    public function openMicProfile(ServerRequestInterface $request): ResponseInterface
    {
        $openMic = $request->getAttribute(OpenMic::class);
        $user = $request->getAttribute('user');
        $admin = $request->getAttribute('admin');
        $events = $this->openMicService->getEvents($openMic);
        $hasLiveEvents = $this->openMicService->hasLiveEvents($events);
        $isFavourite = false;

        if ($user) {
            $isFavourite = $this->openMicService->isFavourite($user, $openMic);
        }

        $body = $this->getView()->render('app::open-mic-profile', [
            'openMic' => $openMic,
            'user' => $user,
            'admin' => $admin,
            'hasLiveEvents' => $hasLiveEvents,
            'events' => $events,
            'isFavourite' => $isFavourite,
        ]);

        return new HtmlResponse($body);
    }

    public function eventLineup(ServerRequestInterface $request): ResponseInterface
    {
        $openMic = $request->getAttribute(OpenMic::class);
        $eventId = $request->getAttribute('eventId');
        $event = $this->entityManager->getRepository(Event::class)->find($eventId);

        if (!$event) {
            throw new Exception(Exception::GHOST_SHIP, 404);
        }

        $now = new DateTime('now', new DateTimeZone('UTC'));

        $body = $this->getView()->render('app::open-mic-event-lineup', [
            'openMic' => $openMic,
            'event' => $event,
            'now' => $now
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::live-now']);
    }

    public function toggleFavourite(ServerRequestInterface $request): ResponseInterface
    {
        $user = $request->getAttribute('user');
        $openMic = $request->getAttribute(OpenMic::class);

        if ($this->openMicService->isFavourite($user, $openMic)) {
            $this->openMicService->removeFavourite($user, $openMic);
        } else {
            $this->openMicService->addFavourite($user, $openMic);
        }

        return new RedirectResponse('/open-mic/' . $openMic->getUrlSlug());
    }
}
