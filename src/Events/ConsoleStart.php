<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;
use SigmaPHP\Console\App;

/**
 * Console Start Event Class
 */
class ConsoleStart extends Event
{
    /**
     * @var App $app
     */
    protected App $app;

    /**
     * ConsoleStart Constructor
     *
     * @param App $app
     */
    public function __construct(App $app)
    {
        $this->app = $app;
    }

    /**
     * Get console app.
     *
     * @return App
     */
    public function getApp(): App
    {
        return $this->app;
    }
}
