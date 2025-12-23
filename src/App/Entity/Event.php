<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use DateTime;

class Event
{
    private OpenMic $openMic;
    private Venue $venue;
    private DateTime $startTime;
    private bool $cancelled = false;

    public function isCancelled(): bool
    {
        return $this->cancelled;
    }

    public function setCancelled(bool $cancelled): void
    {
        $this->cancelled = $cancelled;
    }

    public function getOpenMic(): OpenMic
    {
        return $this->openMic;
    }

    public function setOpenMic(OpenMic $openMic): void
    {
        $this->openMic = $openMic;
    }

    public function getStartTime(): DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(DateTime $startTime): void
    {
        $this->startTime = $startTime;
    }

    public function getVenue(): Venue
    {
        return $this->venue;
    }

    public function setVenue(Venue $venue): void
    {
        $this->venue = $venue;
    }
}
