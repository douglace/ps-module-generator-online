<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\ToggleArticleCommand;

interface ToggleArticleCommandHandlerInterface
{
    public function handle(ToggleArticleCommand $command);
}