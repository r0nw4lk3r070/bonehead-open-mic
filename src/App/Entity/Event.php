<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use Bone\BoneDoctrine\Traits\HasId;
use DateTime;
use Del\Entity\User;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Event
{
    use HasId;

    #[ORM\ManyToOne(targetEntity: OpenMic::class, inversedBy: 'events')]
    private OpenMic $openMic;

    #[ORM\ManyToOne(targetEntity: Venue::class)]
    private Venue $venue;

    #[ORM\Column(type: 'datetime')]
    private DateTime $startTime;

    #[ORM\Column(type: 'datetime')]
    private DateTime $endTime;

    #[ORM\Column(type: 'boolean')]
    private bool $cancelled = false;

    #[ORM\Column(type: 'boolean')]
    private bool $placeholder = true;

    #[ORM\Column(type: 'integer')]
    private int $preCheckIn = 0;

    #[ORM\OneToMany(targetEntity: Player::class, mappedBy: 'event')]
    private Collection $players;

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

    public function getEndTime(): DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(DateTime $endTime): void
    {
        $this->endTime = $endTime;
    }

    public function canCheckIn(): bool
    {
        $now = new DateTime();
        $isWithinCheckinTimeframe= $now >= $this->startTime && $now <= $this->endTime;

        if ($isWithinCheckinTimeframe && $this->cancelled === false) {
            $checkInTime = clone $this->startTime;
            $endTime = clone $this->endTime;
            $checkInTime->modify('-' . $this->preCheckIn . ' hours');
            $endTime->modify('+' . $this->openMic->getDuration() . ' hours');

            if ($checkInTime < $now && $now < $endTime) {
                return true;
            }
        }

        return false;
    }
}
