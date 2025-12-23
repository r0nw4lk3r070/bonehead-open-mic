<?php

declare(strict_types=1);

namespace Bone\App\Controller;

use Bone\App\Entity\OpenMic;
use Bone\App\Service\OpenMicService;
use Bone\BoneDoctrine\EntityManagerAwareInterface;
use Bone\BoneDoctrine\Traits\HasEntityManagerTrait;
use Bone\Controller\Controller;
use Bone\Http\Response\HtmlResponse;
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
        $events = $this->openMicService->getEvents($openMic);
        $nextEvent = array_shift($events);
        $body = $this->getView()->render('app::open-mic-profile', [
            'openMic' => $openMic,
            'user' => $user,
            'nextEvent' => $nextEvent,
            'events' => $events
        ]);

        return new HtmlResponse($body);
    }
}
