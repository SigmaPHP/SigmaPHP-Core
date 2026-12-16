<?php

use PHPUnit\Runner\BeforeFirstTestHook;
use PHPUnit\Runner\AfterLastTestHook;
use SigmaPHP\Core\Tests\BaseHooks;

/**
 * PHPUnit Hooks (for PHPUnit 9.x)
 */
class GlobalHooksLegacy extends BaseHooks implements
    BeforeFirstTestHook, AfterLastTestHook
{
    /**
     * Execute before first test PHPUnit Hook.
     *
     * @return void
     */
    public function executeBeforeFirstTest(): void
    {
        $this->setScriptName();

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
    public function executeAfterLastTest(): void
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
