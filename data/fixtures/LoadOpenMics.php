<?php

namespace Fixtures;

use Bone\Address\Entity\Address;
use Bone\App\Entity\OpenMic;
use Bone\App\Entity\Venue;
use Bone\Exception;
use Del\Entity\User;
use Del\Factory\CountryFactory;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LoadOpenMics implements FixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $user = $manager->getRepository(User::class)->find(1);

        if (!$user) {
            throw new Exception('Run vendor/bin/bone migrant:vendor-fixtures first');
        }

        $openMic = new OpenMic();
        $openMic->setName('Leuven Open Mic');
        $openMic->setDescription('Come along and sing a song!');
        $openMic->setUser($user);

        $venue = new Venue();
        $venue->setName('Café De Fiere Margriet');
        $venue->setDescription('The heart of music in Leuven');
        $venue->setUser($user);

        $address = new Address();
        $address->setAdd1('Margarethaplein 11');
        $address->setCity('Leuven');
        $address->setPostcode('3000');
        $address->setCountry(CountryFactory::generate('BE'));
        $address->setLatitude(50.87971406387063);
        $address->setLongitude(4.701796785354874);

        $venue->setAddress($address);
        $openMic->setVenue($venue);

        $manager->persist($address);
        $manager->persist($venue);
        $manager->persist($openMic);
        $manager->flush();
    }
}
