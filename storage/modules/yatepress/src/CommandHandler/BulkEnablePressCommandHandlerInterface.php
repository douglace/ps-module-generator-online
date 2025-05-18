<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\BulkEnablePressCommand;

interface BulkEnablePressCommandHandlerInterface
{
    /**
     * @param BulkEnablePressCommand $command
     */
    public function handle(BulkEnablePressCommand $command);
}