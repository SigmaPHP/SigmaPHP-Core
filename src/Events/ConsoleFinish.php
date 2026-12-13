<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;
use SigmaPHP\Console\App;

/**
 * Console Finish Event Class
 */
class ConsoleFinish extends Event
{
    /**
     * @var App $app
     */
    protected App $app;

    /**
     * ConsoleFinish Constructor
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
