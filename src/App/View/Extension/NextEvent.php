<?php

declare(strict_types=1);

namespace Bone\App\View\Extension;

use Bone\App\Entity\OpenMic;
use Bone\App\Service\OpenMicService;
use Del\Entity\UserInterface;
use League\Plates\Engine;
use League\Plates\Extension\ExtensionInterface;

class NextEvent implements ExtensionInterface
{
    private Engine $engine;

    public function __construct(
        private OpenMicService $openMicService,
    ) {}

    public function register(Engine $engine)
    {
        $this->engine = $engine;
        $engine->registerFunction('nextEvent', [$this, 'nextEvent']);
    }

    public function nextEvent(OpenMic $openMic, ?UserInterface $user, ?UserInterface $admin): string
    {
        $events = $this->openMicService->getEvents($openMic);
        $nextEvent = count($events) ? array_shift($events) : null;
        $start = null;
        $end = null;
        $isSameDay = false;
        $isLive = false;
        $canCheckIn = false;


        if ($nextEvent) {
            $now = new \DateTime();
            $start = $nextEvent->getStartTime();
            $end = (clone $start)->modify('+' . $openMic->getDuration() .' hours');
            $timezone = $openMic->getVenue()->getAddress()->getCountry()->getTimezone();
            $isSameDay = $start->format('Y-m-d') === $now->format('Y-m-d');
            $start->setTimezone($timezone);
            $end->setTimezone($timezone);
            $isLive = $start < $now && $now < $end;
        }


        return $this->engine->render('app::next-event-ext', [
            'openMic' => $openMic,
            'isUser' => $user ? true : false,
            'isAdmin' => $admin ? true : false,
            'event' => $nextEvent,
            'isSameDay' => $isSameDay,
            'isLive' => $isLive,
            'start' => $start,
            'end' => $end,
            'canCheckIn' => $canCheckIn,
        ]);
    }
}
