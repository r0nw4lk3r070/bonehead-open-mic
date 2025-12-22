<?php

declare(strict_types=1);

namespace Bone\App\Http\Controller\Admin;

use Bone\App\Entity\OpenMic;
use Bone\App\Service\OpenMicService;
use Bone\BoneDoctrine\Http\Controller\AdminController;

class OpenMicAdminController extends AdminController
{
    public function getServiceClass(): string
    {
        return OpenMicService::class;
    }

    public function getEntityClass(): string
    {
        return OpenMic::class;
    }
}
