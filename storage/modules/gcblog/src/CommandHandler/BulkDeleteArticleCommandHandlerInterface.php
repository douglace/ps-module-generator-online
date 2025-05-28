<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkDeleteArticleCommand;

interface BulkDeleteArticleCommandHandlerInterface
{
    /**
     * @param BulkDeleteArticleCommand $command
     */
    public function handle(BulkDeleteArticleCommand $command);
}