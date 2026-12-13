<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;

/**
 * Action Execution Event Class
 */
class ActionExecution extends Event
{
    /**
     * @var string $controller
     */
    protected string $controller;

    /**
     * @var string $action
     */
    protected string $action;

    /**
     * @var array $arguments
     */
    protected array $arguments;

    /**
     * ActionExecution Constructor
     *
     * @param string $controller
     * @param string $action
     * @param array $arguments
     */
    public function __construct(
        string $controller,
        string $action,
        array $arguments
    ) {
        $this->controller = $controller;
        $this->action = $action;
        $this->arguments = $arguments;
    }

    /**
     * Get the controller.
     *
     * @return string
     */
    public function getController(): string
    {
        return $this->controller;
    }

    /**
     * Get the action that will be executed.
     *
     * @return string
     */
    public function getAction(): string
    {
        return $this->action;
    }

    /**
     * Get the arguments that will be passed to the action.
     *
     * @return array
     */
    public function getArguments(): array
    {
        return $this->arguments;
    }
}
