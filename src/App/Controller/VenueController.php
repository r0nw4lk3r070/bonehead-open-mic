<?php

declare(strict_types=1);

namespace Bone\App\Controller;

use Bone\BoneDoctrine\EntityManagerAwareInterface;
use Bone\BoneDoctrine\Traits\HasEntityManagerTrait;
use Bone\Controller\Controller;
use Bone\Http\Response\HtmlResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class VenueController extends Controller implements EntityManagerAwareInterface
{
    use HasEntityManagerTrait;

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $body = $this->getView()->render('venues::index', []);

        return new HtmlResponse($body);
    }
}
