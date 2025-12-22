<?php

declare(strict_types=1);

namespace Bone\App\View\Extension;

use Del\Entity\User;
use Del\SessionManager;
use Doctrine\ORM\EntityManagerInterface;
use League\Plates\Engine;
use League\Plates\Extension\ExtensionInterface;
use League\Plates\Template\Template;

class LoginNav implements ExtensionInterface
{
    public ?Template $template = null;
    public Engine $engine;

    public function __construct(
        private EntityManagerInterface $entityManager
    ) {}

    public function register(Engine $engine)
    {
        $engine->registerFunction('loginNav', [$this, 'loginNav']);
        $this->engine = $engine;
    }

    public function loginNav() : string
    {
        $user = null;
        $session = SessionManager::getInstance();

        if ($session->has('user')) {
            $userId = $session->get('user');
            $user = $this->entityManager->getRepository(User::class)->find($userId);
        }

        return $this->engine->render('app::login-nav', [
            'user' => $user,
        ]);
    }
}
