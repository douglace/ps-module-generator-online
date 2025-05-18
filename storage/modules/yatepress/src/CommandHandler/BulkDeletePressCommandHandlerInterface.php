<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\BulkDeletePressCommand;

interface BulkDeletePressCommandHandlerInterface
{
    /**
     * @param BulkDeletePressCommand $command
     */
    public function handle(BulkDeletePressCommand $command);
}