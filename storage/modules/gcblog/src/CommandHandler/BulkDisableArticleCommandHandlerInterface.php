<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\BulkDisableArticleCommand;

interface BulkDisableArticleCommandHandlerInterface
{
    /**
     * @param BulkDisableArticleCommand $command
     */
    public function handle(BulkDisableArticleCommand $command);
}