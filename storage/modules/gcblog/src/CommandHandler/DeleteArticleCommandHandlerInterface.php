<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\DeleteArticleCommand;

interface DeleteArticleCommandHandlerInterface
{
    public function handle(DeleteArticleCommand $command);
}