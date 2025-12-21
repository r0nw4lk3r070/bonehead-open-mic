<?php

declare(strict_types=1);

namespace Bone\App\Http\Controller\Api;

use Bone\App\Service\VenueService;
use Bone\Http\Controller\ApiController;

class VenueController extends ApiController
{
    public function getServiceClass(): string
    {
        return VenueService::class;
    }
}
