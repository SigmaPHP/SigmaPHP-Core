<?php

use PHPUnit\Event\TestRunner\Finished;
use PHPUnit\Event\TestRunner\FinishedSubscriber;
use PHPUnit\Event\TestRunner\Started;
use PHPUnit\Event\TestRunner\StartedSubscriber;
use PHPUnit\Runner\Extension\Extension;
use PHPUnit\Runner\Extension\Facade;
use PHPUnit\Runner\Extension\ParameterCollection;
use PHPUnit\TextUI\Configuration\Configuration;
use SigmaPHP\Core\Tests\BaseHooks;

/**
 * PHPUnit Hooks
 */
class GlobalHooks extends BaseHooks implements Extension
{
    /**
     * @inheritDoc
     */
    public function bootstrap(
        Configuration $configuration,
        Facade $facade,
        ParameterCollection $parameters
    ): void {
        $facade->registerSubscriber(
            new class($this) implements StartedSubscriber
            {
                public function __construct(private GlobalHooks $extension) {}

                public function notify(Started $event): void
                {
                    $this->extension->executeBeforeFirstTest();
                }
            }
        );

        $facade->registerSubscriber(
            new class($this) implements FinishedSubscriber
            {
                public function __construct(private GlobalHooks $extension) {}

                public function notify(Finished $event): void
                {
                    $this->extension->afterAllTestsDone();
                }
            }
        );
    }

    /**
     * Execute before first test PHPUnit Hook.
     *
     * @return void
     */
    public function executeBeforeFirstTest(): void
    {
        $this->setScriptName("index.php");

        $this->createEnvFile();
        $this->createConfigFiles();
        $this->createTemplates();
        $this->createRoutes();
        $this->createFileStorage();
        $this->createControllers();
        $this->createMiddlewares();
        $this->createProviders();
        $this->createPublic();
        $this->createCommands();
        $this->createEvents();
        $this->createListeners();

        // create and initialize new Kernel instance
        new \SigmaPHP\Core\App\Kernel();
    }

    /**
     * Execute after last test PHPUnit Hook.
     *
     * @return void
     */
    public function afterAllTestsDone(): void
    {
        $this->removeEnvFile();
        $this->removeConfigFiles();
        $this->removeTemplates();
        $this->removeRoutes();
        $this->removeFileStorage();
        $this->removeControllers();
        $this->removeMiddlewares();
        $this->removeProviders();
        $this->removePublic();
        $this->removeCommands();
        $this->removeEvents();
        $this->removeListeners();
    }
}
