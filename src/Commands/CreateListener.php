<?php

namespace SigmaPHP\Core\Commands;

use SigmaPHP\Core\Commands\CoreCommand;

/**
 * Create Listener Command.
 */
class CreateListener extends CoreCommand
{
    /**
     * Initialize the command.
     *
     * @return void
     */
    public function init()
    {
        $this->setName('create:listener');
        $this->setDescription('Create a new listener');

        $this->addArgument('name', 'Listener\'s name');
    }

    /**
     * Execute.
     *
     * @return void
     */
    public function execute()
    {
        $this->createClass(
            config('app.listeners_path'),
            'listener',
            $this->getArgument('name')
        );
    }
}
