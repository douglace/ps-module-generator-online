<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkDisableCategoryCommand;

interface BulkDisableCategoryCommandHandlerInterface
{
    /**
     * @param BulkDisableCategoryCommand $command
     */
    public function handle(BulkDisableCategoryCommand $command);
}