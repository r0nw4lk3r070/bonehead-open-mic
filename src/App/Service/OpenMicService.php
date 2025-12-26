<?php

declare(strict_types=1);

namespace Bone\App\Service;

use Bone\Address\Service\AddressService;
use Bone\App\Entity\Event;
use Bone\App\Entity\FavouriteOpenMic;
use Bone\App\Entity\OpenMic;
use Bone\App\Entity\Venue;
use Bone\BoneDoctrine\Service\RestService;
use DateTime;
use DateTimeZone;
use Del\Entity\UserInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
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

    public function getNextEvent(OpenMic $openMic): ?Event
    {
        $events = $this->getEvents($openMic);

        return array_shift($events);
    }

    private function getUpcomingManagedEvents(OpenMic $openMic): array
    {
        $now = new DateTime('now', new DateTimeZone('UTC'));
        $qb = $this->entityManager->getRepository(Event::class)->createQueryBuilder('e');
        $qb->where('e.openMic = :openMic')->setParameter('openMic', $openMic);
        $qb->andWhere('e.endTime >= :endTime')->setParameter('endTime', $now);

        return $qb->getQuery()->getResult();
    }

    /** @return Event[] */
    public function getEvents(OpenMic $openMic, $limit = 5): array
    {
        $events = [];
        $recurringEvents = [];
        $managedEvents = $this->getUpcomingManagedEvents($openMic);
        $filterDates = [];
        $now = new DateTime('now', new DateTimeZone('UTC'));

        if ($openMic->isRecurring()) {
            foreach ($this->getRecurringEvents($openMic, $limit) as $date ) {
                $event = new Event();
                $event->setOpenMic($openMic);
                $event->setVenue($openMic->getVenue());
                $event->setStartTime($date);
                $endTime = clone $date;
                $endTime->modify('+' . $openMic->getDuration() . ' hours');
                $event->setEndTime($endTime);

                if ($endTime > $now) {
                    $recurringEvents[] = $event;
                }
            }
        }

        foreach ($managedEvents as $event) {
            $filterDates[] = $event->getStartTime()->format('Y-m-d H:i:s');
            $events[] = $event;
        }

        foreach ($recurringEvents as $event) {
            if (!in_array($event->getStartTime()->format('Y-m-d H:i:s'), $filterDates, true)) {
                $events[] = $event;
            }
        }

        usort($events, function (Event $a, Event $b) {
           return $a->getStartTime() <=> $b->getStartTime();
        });

        return \array_slice($events, 0, $limit);
    }

    private function getRecurringEvents(OpenMic $openMic, $limit = 5): array
    {
        $events = [];
        $date = new DateTime('now', new DateTimeZone('UTC'));
        $now = new DateTime('now', new DateTimeZone('UTC'));
        $date->setTimezone($openMic->getVenue()->getAddress()->getCountry()->getTimezone());
        $startTime = $openMic->getStartTime();
        $date->setTime((int) $startTime->format('H'), (int) $startTime->format('i'));
        $endTime = (clone $date)->modify('+' . $openMic->getDuration() . ' hours');

        if ($endTime < $now) {
            $date->modify('+1 day');
        }

        switch ($openMic->getRecurrence()) {
            case 'W':
                while ($date->format('D') !== $openMic->getDay()) {
                    $date->modify('+1 day');
                }

                $events[] = $date;

                for ($x=0; $x < ($limit -  1); $x++) {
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

    public function hasLiveEvents(array $events): bool
    {
        $now = new DateTime('now', new DateTimeZone('UTC'));

        foreach ($events as $event) {
            if ($event->getStartTime() < $now && $event->getEndTime() > $now) {
                return true;
            }
        }

        return false;
    }

    public function addFavourite(UserInterface $user, OpenMic $openMic): FavouriteOpenMic
    {
        $favourite = new FavouriteOpenMic();
        $favourite->setUser($user);
        $favourite->setOpenMic($openMic);
        $this->entityManager->persist($favourite);
        $this->entityManager->flush();

        return $favourite;
    }

    public function removeFavourite(UserInterface $user, OpenMic $openMic): void
    {
        $favourite = $this->entityManager->getRepository(FavouriteOpenMic::class)->findOneBy([
            'user' => $user,
            'openMic' => $openMic
        ]);

        if ($favourite) {
            $this->entityManager->remove($favourite);
            $this->entityManager->flush();
        }
    }

    /** @return FavouriteOpenMic[]  */
    public function getFavourites(UserInterface $user): array
    {
        return $this->entityManager->getRepository(FavouriteOpenMic::class)->findBy([
            'user' => $user
        ]);
    }

    public function isFavourite(UserInterface $user, OpenMic $openMic): array
    {
        return $this->entityManager->getRepository(FavouriteOpenMic::class)->findBy([
            'user' => $user
        ]);
    }
}
