<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use Bone\BoneDoctrine\Traits\HasId;
use Del\Entity\User;
use Del\Entity\UserInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class FavouriteOpenMic
{
    use HasId;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private UserInterface $user;

    #[ORM\ManyToOne(targetEntity: OpenMic::class,)]
    private OpenMic $openMic;

    public function getOpenMic(): OpenMic
    {
        return $this->openMic;
    }

    public function setOpenMic(OpenMic $openMic): void
    {
        $this->openMic = $openMic;
    }

    public function getUser(): UserInterface
    {
        return $this->user;
    }

    public function setUser(UserInterface $user): void
    {
        $this->user = $user;
    }
}
