<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkDeleteCategoryCommand;

interface BulkDeleteCategoryCommandHandlerInterface
{
    /**
     * @param BulkDeleteCategoryCommand $command
     */
    public function handle(BulkDeleteCategoryCommand $command);
}