<?php

namespace SigmaPHP\Core\Tests\Events;

use SigmaPHP\Events\Interfaces\ListenerInterface;

/**
 * Dummy Listener Class
 */
class DummyListener implements ListenerInterface
{
    /**
     * Process a listener.
     *
     * @param object $event
     * @return void
     */
    public function handle(object $event): void
    {
        echo "Test ";
    }
}
