<?php

namespace SigmaPHP\Core\Events;

use SigmaPHP\Events\Event;

/**
 * Exception Caught Event Class
 */
class ExceptionCaught extends Event
{
    /**
     * @var \Throwable $exception
     */
    protected \Throwable $exception;

    /**
     * ExceptionCaught Constructor
     *
     * @param \Throwable $exception
     */
    public function __construct(\Throwable $exception)
    {
        $this->exception = $exception;
    }

    /**
     * Get the exception.
     *
     * @return \Throwable
     */
    public function getException(): \Throwable
    {
        return $this->exception;
    }
}
