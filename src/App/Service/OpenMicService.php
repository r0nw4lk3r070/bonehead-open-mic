<?php

declare(strict_types=1);

namespace Bone\App\Service;

use Bone\Address\Service\AddressService;
use Bone\App\Entity\Event;
use Bone\App\Entity\OpenMic;
use Bone\App\Entity\Venue;
use Bone\BoneDoctrine\Service\RestService;
use Del\Entity\UserInterface;
use Doctrine\ORM\EntityManagerInterface;


class OpenMicService extends RestService
{
    public function __construct(EntityManagerInterface $em, private AddressService $addressService)
    {
        parent::__construct($em);
    }

    public function getEntityClass(): string
    {
        return OpenMic::class;
    }

    public function createFromFormData(array $data, UserInterface $user): OpenMic
    {
        $slug = str_replace(' ', '-', \strtolower($data['name']));
        $openMic = new OpenMic();
        $openMic->setName($data['name']);
        $openMic->setDescription($data['description']);
        $openMic->setUrlSlug($slug);
        $venue = new Venue();
        $address = $this->addressService->createFromArray($data);
        $address->setPerson($user->getPerson());
        $slug = str_replace(' ', '-', \strtolower($data['venueName']));
        $venue->setName($data['venueName']);
        $venue->setDescription($data['venueDescription']);
        $venue->setAddress($address);
        $venue->setUser($user);
        $venue->setUrlSlug($slug);
        $venue->setCreatedBy($user->getId());
        $openMic->setVenue($venue);
        $openMic->setUser($user);

        return $openMic;
    }

    public function getEvents(OpenMic $openMic): array
    {
        $events = [];

        if ($openMic->isRecurring()) {
            foreach ($this->getRecurringEvents($openMic) as $date ) {
                $event = new Event();
                $event->setOpenMic($openMic);
                $event->setVenue($openMic->getVenue());
                $event->setStartTime($date);

                $events[] = $event;
            }
        }

        return $events;
    }

    private function getRecurringEvents(OpenMic $openMic): array
    {
        $events = [];
        $date = new \DateTime();
        $date->setTimezone($openMic->getVenue()->getAddress()->getCountry()->getTimezone());
        $startTime = $openMic->getStartTime();
        $date->setTime((int) $startTime->format('H'), (int) $startTime->format('i'));

        switch ($openMic->getRecurrence()) {
            case 'W':
                while ($date->format('D') !== $openMic->getDay()) {
                    $date->modify('+1 day');
                }

                $events[] = $date;

                for ($x=0; $x < 4; $x++) {
                    $date = clone $date;
                    $date->modify('+1 week');
                    $events[] = $date;
                }

                return $events;
            case 'F':
                while ($date->format('D') !== $openMic->getDay()) {
                    $date->modify('+1 day');
                }

                $events[] = $date;
                $date->modify('+2 weeks');
                $events[] = $date;
                $date->modify('+2 weeks');
                $events[] = $date;
                $date->modify('+3 weeks');
                $events[] = $date;
                $date->modify('+3 weeks');
                $events[] = $date;

                return $events;
                break;
            case 'M':

                break;
            case 'MF':

                break;
            case 'ML':

                break;
        }

        return $events;
    }
}
