<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\ToggleCategoryCommand;

interface ToggleCategoryCommandHandlerInterface
{
    public function handle(ToggleCategoryCommand $command);
}