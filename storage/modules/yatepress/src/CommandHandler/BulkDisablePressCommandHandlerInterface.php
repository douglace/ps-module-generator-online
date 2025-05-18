<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\BulkDisablePressCommand;

interface BulkDisablePressCommandHandlerInterface
{
    /**
     * @param BulkDisablePressCommand $command
     */
    public function handle(BulkDisablePressCommand $command);
}