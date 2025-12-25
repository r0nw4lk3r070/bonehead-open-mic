<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use Bone\BoneDoctrine\Traits\HasId;
use Del\Entity\User;
use Del\Entity\UserInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Player
{
    use HasId;

    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'players')]
    private Event $event;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private UserInterface $user;
}
