<?php

namespace Tests\Unit\App\Controller;

use Barnacle\Container;
use Bone\App\Controller\IndexController;
use Bone\Controller\Init;
use Bone\Http\Response\HtmlResponse;
use Bone\Router\Router;
use Bone\Server\SiteConfig;
use Bone\View\ViewEngine;
use Bone\View\ViewEngineInterface;
use Codeception\Test\Unit;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ObjectRepository;
use Laminas\Diactoros\ServerRequest;
use Laminas\Diactoros\Uri;
use Laminas\I18n\Translator\Translator;

class IndexControllerTest extends Unit
{
    /**
     * @var \Tests\Support\UnitTester
     */
    protected $tester;

    /** @var IndexController */
    protected $controller;

    /**
     * @throws \Exception
     */
    protected function _before()
    {
        $container = new Container();

        $router = new Router();
        $view = $this->getMockBuilder(ViewEngineInterface::class)->getMock();
        $view->expects($this->any())->method('render')->willReturn('x');
        $translator = $this->getMockBuilder(Translator::class)->getMock();
        $site = $this->getMockBuilder(SiteConfig::class)->disableOriginalConstructor()->getMock();
        $repo = $this->getMockBuilder(EntityRepository::class)->disableOriginalConstructor()->getMock();
        $em = $this->getMockBuilder(EntityManagerInterface::class)->getMock();
        $qb = $this->getMockBuilder(QueryBuilder::class)->disableOriginalConstructor()->getMock();
        $query = $this->getMockBuilder(Query::class)->disableOriginalConstructor()->getMock();
        $em->expects($this->any())->method('getRepository')->willReturn($repo);
        $repo->expects($this->any())->method('createQueryBuilder')->willReturn($qb);
        $qb->expects($this->any())->method('select')->willReturn($qb);
        $qb->expects($this->any())->method('join')->willReturn($qb);
        $qb->expects($this->any())->method('groupBy')->willReturn($qb);
        $qb->expects($this->any())->method('getQuery')->willReturn($query);
        $query->expects($this->any())->method('getResult')->willReturn([]);

        $container[EntityManagerInterface::class] = $em;
        $container[Router::class] = $router;
        $container[SiteConfig::class] = $site;
        $container[Translator::class] = $translator;

        $view = $this->make(ViewEngine::class, ['render' => function() {
            return 'rendered content';
        }]);
        $container[ViewEngineInterface::class] = $view;
        $this->controller = new IndexController();
        $this->controller = Init::controller($this->controller, $container);
    }

    protected function _after()
    {
        unset($this->controller);
    }

    public function testIndexAction()
    {
        $this->assertInstanceOf(HtmlResponse::class, $this->controller->index(new ServerRequest([], [], new Uri('/')), []));
    }
}
