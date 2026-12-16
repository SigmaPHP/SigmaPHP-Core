<?php

use SigmaPHP\Core\Tests\TestCases\CommandTestCase;
use SigmaPHP\Core\Commands\CreateListener;

/**
 * Create Listener Command Test
 */
class CreateListenerTest extends CommandTestCase
{
    /**
     * Test command execution.
     *
     * @return void
     */
    public function testCommandExecution(): void
    {
        $targetPath = 'listeners/FakeListener.php';

        $command = $this->commandFactory(CreateListener::class);

        $command->getArguments()['name']->setValue('Fake');

        $command->execute();

        $this->assertTrue(file_exists($targetPath));
    }

    /**
     * Test listener won't be created if already exists.
     *
     * @return void
     */
    public function testListenerWillNotBeCreatedIfAlreadyExists(): void
    {
        $targetPath = 'listeners/FakeListener.php';

        if (!file_exists($targetPath)) {
            touch($targetPath);
        }

        $this->ioHandler->setOutputStream(fopen('php://output', 'r+'));

        $command = $this->commandFactory(CreateListener::class);

        $command->getArguments()['name']->setValue('Fake');

        $command->execute();

        $this->expectOutputRegex(
            "/The listener 'FakeListener' already exists/"
        );

        if (file_exists($targetPath)) {
            unlink($targetPath);
        }
    }
}
