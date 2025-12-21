<?php

declare(strict_types=1);

namespace Bone\App\Service;

use Bone\App\Entity\Venue;
use Bone\BoneDoctrine\Service\RestService;

class VenueService extends RestService
{
    public function getEntityClass(): string
    {
        return Venue::class;
    }
}
