<?php

namespace SigmaPHP\Core\Commands;

use SigmaPHP\Console\Command;

class ListEvents extends Command
{
    /**
     * Initialize the command.
     *
     * @return void
     */
    public function init()
    {
        $this->setName('list:events');

        $this->setDescription(
            'List all registered events and their attached listeners'
        );
    }

    /**
     * Execute.
     *
     * @return void
     */
    public function execute()
    {
        $data = [];
        $header = ['Event', 'Listener', 'Priority'];
        $currentEvent = '';

        foreach (container('dispatcher')->getListeners() as
            $event => $listeners
        ) {
            foreach ($listeners as $listener) {
                $row = [' ', ' ', ' '];

                // event name
                if ($currentEvent != $event) {
                    $row[0] = $event;
                }

                // listener
                $row[1] = is_string($listener['callback']) ?
                    $listener['callback'] :
                    "Closure";

                // priority
                $row[2] = $listener['priority'];


                $data[] = $row;
                $currentEvent = $event;
            }
        }

        $this->table->create($header, $data);
    }
}
