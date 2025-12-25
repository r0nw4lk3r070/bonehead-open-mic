<?php

declare(strict_types=1);

namespace Bone\App\View\Extension;

use Bone\App\Entity\OpenMic;
use Bone\App\Service\OpenMicService;
use Del\Entity\UserInterface;
use League\Plates\Engine;
use League\Plates\Extension\ExtensionInterface;

class UpcomingEvents implements ExtensionInterface
{
    private Engine $engine;

    public function __construct(
        private OpenMicService $openMicService,
    ) {}

    public function register(Engine $engine)
    {
        $this->engine = $engine;
        $engine->registerFunction('upcomingEvents', [$this, 'upcomingEvents']);
    }

    public function upcomingEvents(OpenMic $openMic, ?UserInterface $user = null, ?UserInterface $admin = null)
    {
        $events = $this->openMicService->getEvents($openMic);
        array_shift($events);

        return $this->engine->render('app::upcoming-events-ext', [
            'events' => $events,
            'isUser' => $user ? true : false,
            'isAdmin' => $admin ? true : false,
        ]);
    }
}
