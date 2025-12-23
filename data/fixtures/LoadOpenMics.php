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
        $openMic->setUrlSlug('leuven-open-mic');
        $openMic->setRecurrence('W');
        $openMic->setDay('Tue');
        $openMic->setStartTime(\DateTime::createFromFormat('H:i', '21:00'));
        $openMic->setDuration(3);

        $venue = new Venue();
        $venue->setName('Café De Fiere Margriet');
        $venue->setDescription('The heart of music in the heart of Leuven');
        $venue->setUser($user);
        $venue->setUrlSlug('cafe-de-fiere-margriet');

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

        $openMic = new OpenMic();
        $openMic->setName('Southside Sessions');
        $openMic->setDescription('Come on doon an gies a tune!');
        $openMic->setUser($user);
        $openMic->setUrlSlug('southside-sessions');
        $openMic->setRecurrence('W');
        $openMic->setDay('Sun');
        $openMic->setStartTime(\DateTime::createFromFormat('H:i', '20:00'));
        $openMic->setDuration(3);

        $venue = new Venue();
        $venue->setName('Linen 1906');
        $venue->setDescription('Live music in Shawlands, the southside of Glasgow, Scotland');
        $venue->setUser($user);
        $venue->setUrlSlug('linen-1906');

        $address = new Address();
        $address->setAdd1('1110 Pollokshaws Road');
        $address->setCity('Glasgow');
        $address->setPostcode('G41 2HG');
        $address->setCountry(CountryFactory::generate('GB'));
        $address->setLatitude(55.83078436478795);
        $address->setLongitude(-4.280743906865547);
        $venue->setAddress($address);
        $openMic->setVenue($venue);

        $manager->persist($address);
        $manager->persist($venue);
        $manager->persist($openMic);
        $manager->flush();
    }
}
