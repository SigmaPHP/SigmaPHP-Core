<?php

use SigmaPHP\Core\Tests\TestCases\CommandTestCase;
use SigmaPHP\Core\Commands\ListEvents;
use SigmaPHP\Core\Events\KernelBoot;
use SigmaPHP\Core\Tests\Events\DummyListener;

/**
 * List Events Command Test
 */
class ListEventsTest extends CommandTestCase
{
    /**
     * Test command execution.
     *
     * @return void
     */
    public function testCommandExecution(): void
    {
        container('dispatcher')->addListener(
            KernelBoot::class,
            DummyListener::class,
            5
        );

        container('dispatcher')->addListener(
            KernelBoot::class,
            function ($obj) { echo "KernelBoot event was dispatched"; },
        );

        $command = $this->commandFactory(ListEvents::class);

        $this->ioHandler->setOutputStream(fopen('php://output', 'r+'));

        $command->execute();

        $this->expectOutputString(
            file_get_contents(__DIR__ . '/output/list_events'),
        );
    }
}
