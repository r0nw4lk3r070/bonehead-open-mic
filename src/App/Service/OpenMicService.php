<?php

declare(strict_types=1);

namespace Bone\App\Service;

use Bone\Address\Entity\Address;
use Bone\Address\Service\AddressService;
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
        $openMic = new OpenMic();
        $openMic->setName($data['name']);
        $openMic->setDescription($data['description']);
        $venue = new Venue();
        $address = $this->addressService->createFromArray($data);
        $address->setPerson($user->getPerson());
        $venue->setName($data['venueName']);
        $venue->setDescription($data['venueDescription']);
        $venue->setAddress($address);
        $venue->setUser($user);
        $venue->setCreatedBy($user->getId());
        $openMic->setVenue($venue);
        $openMic->setUser($user);

        return $openMic;
    }
}
