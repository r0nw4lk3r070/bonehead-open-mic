<?php

declare(strict_types=1);

namespace Bone\App\Http\Controller\Admin;

use Bone\App\Entity\Venue;
use Bone\App\Service\VenueService;
use Bone\BoneDoctrine\Http\Controller\AdminController;

class VenueAdminController extends AdminController
{
    public function getServiceClass(): string
    {
        return VenueService::class;
    }

    public function getEntityClass(): string
    {
        return Venue::class;
    }
}
