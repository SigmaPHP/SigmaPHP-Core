<?php

namespace SigmaPHP\Core\Commands;

use SigmaPHP\Core\Commands\CoreCommand;

/**
 * Create Event Command.
 */
class CreateEvent extends CoreCommand
{
    /**
     * Initialize the command.
     *
     * @return void
     */
    public function init()
    {
        $this->setName('create:event');
        $this->setDescription('Create a new event');

        $this->addArgument('name', 'Event\'s name');
    }

    /**
     * Execute.
     *
     * @return void
     */
    public function execute()
    {
        $this->createClass(
            config('app.events_path'),
            'event',
            $this->getArgument('name')
        );
    }
}
