<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;
use SigmaPHP\Core\App\Kernel;

/**
 * Kernel Boot Event Class
 */
class KernelBoot extends Event
{
    /**
     * @var Kernel $app
     */
    protected Kernel $app;

    /**
     * KernelBoot Constructor
     *
     * @param Kernel $app
     */
    public function __construct(Kernel $app)
    {
        $this->app = $app;
    }

    /**
     * Get (HTTP) app.
     *
     * @return Kernel
     */
    public function getApp(): Kernel
    {
        return $this->app;
    }
}
