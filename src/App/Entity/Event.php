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
    private bool $placeholder = true;
    private int $preCheckIn = 0;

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

    public function setPlaceholder(bool $placeholder): void
    {
        $this->placeholder = $placeholder;
    }

    public function isPlaceholder(): bool
    {
        return $this->placeholder;
    }

    public function getPreCheckIn(): int
    {
        return $this->preCheckIn;
    }

    public function setPreCheckIn(int $preCheckIn): void
    {
        $this->preCheckIn = $preCheckIn;
    }

    public function canCheckIn(): bool
    {
        $now = new DateTime();
        $isSameDay = $now->format('Y-m-d') === $this->startTime->format('Y-m-d');

        if ($isSameDay && $this->cancelled === false) {
            $checkInTime = clone $this->startTime;
            $checkInTime->modify('-' . $this->preCheckIn . ' hours');
            $endTime = clone $this->startTime;
            $endTime->modify('+' . $this->openMic->getDuration() . ' hours');

            if ($checkInTime < $now && $now < $endTime) {
                return true;
            }
        }

        return false;
    }
}
