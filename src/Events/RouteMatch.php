<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;
use SigmaPHP\Console\App;

/**
 * Route Match Event Class
 */
class RouteMatch extends Event
{
    /**
     * @var array $route
     */
    protected array $route;

    /**
     * RouteMatch Constructor
     *
     * @param array $route
     */
    public function __construct(array $route)
    {
        $this->route = $route;
    }

    /**
     * Get the matched route.
     *
     * @return array
     */
    public function getRoute(): array
    {
        return $this->route;
    }
}
