<?php

declare(strict_types=1);

namespace Bone\App\Http\Controller\Api;

use Bone\App\Service\OpenMicService;
use Bone\Http\Controller\ApiController;

class OpenMicController extends ApiController
{
    public function getServiceClass(): string
    {
        return OpenMicService::class;
    }
}
