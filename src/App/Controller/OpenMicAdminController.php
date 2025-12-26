<?php

declare(strict_types=1);

namespace Bone\App\Controller;

use Bone\App\Entity\Event;
use Bone\App\Entity\OpenMic;
use Bone\App\Form\OpenMicForm;
use Bone\App\Service\OpenMicService;
use Bone\BoneDoctrine\EntityManagerAwareInterface;
use Bone\BoneDoctrine\Traits\HasEntityManagerTrait;
use Bone\Controller\Controller;
use Bone\Http\Response\HtmlResponse;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Laminas\Diactoros\Response\RedirectResponse;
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
        $user = $request->getAttribute('user');
        $favourites = $this->openMicService->getFavourites($user);
        $organised = $this->getEntityManager()->getRepository(OpenMic::class)->findBy([
            'user' => $user,
        ]);

        $body = $this->getView()->render('app::my-open-mics', [
            'favourites' => $favourites,
            'organised' => $organised,
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }

    public function create(ServerRequestInterface $request): ResponseInterface
    {
        $message = null;
        $form = new OpenMicForm('new-open-mic');
        $user = $request->getAttribute('user');

        if ($request->getMethod() === 'POST') {
            $post = $request->getParsedBody();
            $form->populate($post);

            if ($form->isValid()) {
                try {
                    $data = $form->getValues();
                    $openMic = $this->openMicService->createFromFormData($data, $user);
                    $this->getEntityManager()->persist($openMic);
                    $this->getEntityManager()->flush();
                    $body = $this->getView()->render('app::open-mic-created', [
                        'urlSlug' => $openMic->getUrlSlug(),
                    ]);
                } catch (UniqueConstraintViolationException $e) {
                    $message = [$this->getTranslator()->translate('This Open Mic already exists.'), 'danger'];
                    $body = $this->getView()->render('app::create-open-mic', [
                        'form' => $form->render(),
                        'message' => $message,
                    ]);
                }
            } else {
                $message = [$this->getTranslator()->translate('There were problems submitting your form'), 'danger'];
                $body = $this->getView()->render('app::create-open-mic', [
                    'form' => $form->render(),
                    'message' => $message,
                ]);
            }
        } else {
            $body = $this->getView()->render('app::create-open-mic', [
                'form' => $form->render(),
                'message' => $message,
            ]);
        }

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }

    public function admin(ServerRequestInterface $request): ResponseInterface
    {
        $openMic = $request->getAttribute(OpenMic::class);
        $events = $this->openMicService->getEvents($openMic);
        $body = $this->getView()->render('app::open-mic-admin', [
            'openMic' => $openMic,
            'events' => $events,
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }

    public function createAndStartCheckIn(ServerRequestInterface $request): ResponseInterface
    {
        $openMic = $request->getAttribute(OpenMic::class);
        $event = $this->openMicService->getNextEvent($openMic);

        if ($event) {
            $event->setPlaceholder(false);
            $this->getEntityManager()->persist($event);
            $this->getEntityManager()->flush();
        }

        return new RedirectResponse('/open-mic/' . $openMic->getUrlSlug());
    }

    public function manageEvent(ServerRequestInterface $request): ResponseInterface
    {
        $openMic  = $request->getAttribute(OpenMic::class);
        $event  = $request->getAttribute(Event::class);
        $players = $request->getAttribute('players');
        $body = $this->getView()->render('app::open-mic-event-admin', [
            'openMic' => $openMic,
            'event' => $event,
            'players' => $players,
        ]);

        return new HtmlResponse($body, 200, ['layout' => 'layouts::admin']);
    }
}
