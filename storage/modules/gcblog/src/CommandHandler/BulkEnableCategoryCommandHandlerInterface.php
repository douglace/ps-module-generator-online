<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkEnableCategoryCommand;

interface BulkEnableCategoryCommandHandlerInterface
{
    /**
     * @param BulkEnableCategoryCommand $command
     */
    public function handle(BulkEnableCategoryCommand $command);
}