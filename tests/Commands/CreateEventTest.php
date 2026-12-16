<?php

use SigmaPHP\Core\Tests\TestCases\CommandTestCase;
use SigmaPHP\Core\Commands\CreateEvent;

/**
 * Create Event Command Test
 */
class CreateEventTest extends CommandTestCase
{
    /**
     * Test command execution.
     *
     * @return void
     */
    public function testCommandExecution(): void
    {
        $targetPath = 'events/FakeEvent.php';

        $command = $this->commandFactory(CreateEvent::class);

        $command->getArguments()['name']->setValue('Fake');

        $command->execute();

        $this->assertTrue(file_exists($targetPath));
    }

    /**
     * Test event won't be created if already exists.
     *
     * @return void
     */
    public function testEventWillNotBeCreatedIfAlreadyExists(): void
    {
        $targetPath = 'events/FakeEvent.php';

        if (!file_exists($targetPath)) {
            touch($targetPath);
        }

        $this->ioHandler->setOutputStream(fopen('php://output', 'r+'));

        $command = $this->commandFactory(CreateEvent::class);

        $command->getArguments()['name']->setValue('Fake');

        $command->execute();

        $this->expectOutputRegex(
            "/The event 'FakeEvent' already exists/"
        );

        if (file_exists($targetPath)) {
            unlink($targetPath);
        }
    }
}
