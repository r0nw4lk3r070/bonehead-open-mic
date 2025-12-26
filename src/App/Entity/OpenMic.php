<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use Bone\BoneDoctrine\Attributes\Visibility;
use Bone\BoneDoctrine\Traits\HasId;
use Bone\BoneDoctrine\Traits\HasName;
use Bone\BoneDoctrine\Traits\HasURLSlug;
use DateTimeInterface;
use DateTimeZone;
use Del\Form\Field\Attributes\Field;
use Del\Form\Traits\HasFormFields;
use Del\Traits\HasUser;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'open_mic_unique', columns: ['name', 'urlSlug'])]
class OpenMic
{
    const RECURRENCE = [
        'W' => 'Every week on %s at %s',
        'F' => 'Every fortnight on %s at %s',
        'M' => 'Every month on the %s at %s',
    ];

    use HasFormFields;
    use HasId;
    use HasName;

    #[ORM\Column(type: 'string', length: 255)]
    #[Field('required|string|max:255')]
    #[Visibility('all')]
    private string $description = '';

    #[ORM\ManyToOne(targetEntity: Venue::class, cascade: ['persist'])]
    private Venue $venue;

    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'openMic')]
    #[ORM\OrderBy(['startTime' => 'ASC'])]
    private Collection $events;

    use HasUser;
    use HasURLSlug;

    #[ORM\Column(type: 'string', length: 2, nullable: true)]
    private ?string $recurrence = null;

    #[ORM\Column(type: 'string', length: 3, nullable: true)]
    private ?string $day = '';

    #[ORM\Column(type: 'time', length: 3, nullable: true)]
    private ?DateTimeInterface $startTime = null;

    #[ORM\Column(type: 'float', precision: 5, scale: 2, nullable: true)]
    private ?float $duration = null;

    #[ORM\Column(type: 'integer', length: 5)]
    private int $preCheckIn = 0;

    public function __construct()
    {
        $this->events = new ArrayCollection();
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getVenue(): Venue
    {
        return $this->venue;
    }

    public function setVenue(Venue $venue): void
    {
        $this->venue = $venue;
    }

    public function getDay(): string
    {
        return $this->day;
    }

    public function setDay(string $day): void
    {
        $this->day = $day;
    }

    public function getRecurrence(): string
    {
        return $this->recurrence;
    }

    public function setRecurrence(string $recurrence): void
    {
        $this->recurrence = $recurrence;
    }

    public function getDuration(): ?float
    {
        return $this->duration;
    }

    public function setDuration(?float $duration): void
    {
        $this->duration = $duration;
    }

    public function getStartTime(): ?DateTimeInterface
    {
        return $this->startTime;
    }

    public function setStartTime(?DateTimeInterface $startTime): void
    {
        $this->startTime = $startTime;
    }

    public function isRecurring(): bool
    {
        return $this->recurrence !== null;
    }

    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function setEvents(Collection $events): void
    {
        $this->events = $events;
    }

    public function getPreCheckIn(): int
    {
        return $this->preCheckIn;
    }

    public function setPreCheckIn(int $preCheckIn): void
    {
        $this->preCheckIn = $preCheckIn;
    }

    /**
     *@todo monthly etc
     */
    public function getRecurrenceDescription(): string
    {
        $start = $this->getStartTime();
        $start->setTimezone($this->getVenue()->getAddress()->getCountry()->getTimezone());

        return \sprintf(self::RECURRENCE[$this->recurrence], $this->day, $start->format('H:i T'));
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'venue' => $this->venue->toArray(),
            'recurrence' => $this->recurrence,
            'day' => $this->day,
            'startTime' => $this->startTime,
            'duration' => $this->duration,
            'preCheckIn' => $this->preCheckIn,
        ];
    }
}
