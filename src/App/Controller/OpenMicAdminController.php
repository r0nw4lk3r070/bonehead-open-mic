<?php

declare(strict_types=1);

namespace Bone\App\Controller;

use Bone\Address\Service\AddressService;
use Bone\App\Entity\OpenMic;
use Bone\App\Form\OpenMicForm;
use Bone\App\Service\OpenMicService;
use Bone\App\Service\VenueService;
use Bone\BoneDoctrine\EntityManagerAwareInterface;
use Bone\BoneDoctrine\Traits\HasEntityManagerTrait;
use Bone\Controller\Controller;
use Bone\Http\Response\HtmlResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class OpenMicAdminController extends Controller implements EntityManagerAwareInterface
{
    use HasEntityManagerTrait;

    public function __construct(
        private OpenMicService $openMicService,
    ) {}

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $organised = $this->getEntityManager()->getRepository(OpenMic::class)->findBy([
            'user' => $request->getAttribute('user'),
        ]);

        $body = $this->getView()->render('app::my-open-mics', [
            'favourites' => [],
            'organised' => $organised,
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }

    public function create(ServerRequestInterface $request): ResponseInterface
    {
        $form = new OpenMicForm('new-open-mic');

        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody();
            $form->populate($post);

            if ($form->isValid()) {
                $data = $form->getValues();
                $openMic = $this->openMicService->createFromFormData($data);
            }
        }

        $body = $this->getView()->render('app::create-open-mic', [
            'form' => $form->render()
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }
}
