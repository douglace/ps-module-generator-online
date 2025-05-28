<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkEnableArticleCommand;

interface BulkEnableArticleCommandHandlerInterface
{
    /**
     * @param BulkEnableArticleCommand $command
     */
    public function handle(BulkEnableArticleCommand $command);
}