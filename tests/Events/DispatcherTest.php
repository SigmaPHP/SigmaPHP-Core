<?php

namespace SigmaPHP\Core\Tests\TestCases;

use SigmaPHP\Core\Tests\Events\DummyListener;
use PHPUnit\Framework\TestCase;
use SigmaPHP\Core\Events\BeforeRender;
use SigmaPHP\Core\Views\ViewHandler;

/**
 * DispatcherTest Test
 */
class DispatcherTest extends TestCase
{
    /**
     * @var ViewHandler $viewHandler
     */
    private $viewHandler;

    /**
     * DispatcherTest SetUp
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->viewHandler = new ViewHandler('templates', 'cache');

        container('dispatcher')->addListener(
            BeforeRender::class,
            DummyListener::class
        );
    }

    /**
     * Test dispatcher can manage built-in events.
     *
     * @return void
     */
    public function testDispatcherCanManageBuiltInEvents(): void
    {
        if (file_exists('templates/index.template.html')) {
            file_put_contents(
                'templates/index.template.html',
                '<h1>hello {{ $name }}</h1>'
            );
        }

        print $this->viewHandler->render('index', [
            'name' => 'world'
        ]);

        $this->expectOutputString('Test <h1>hello world</h1>');
    }
}


