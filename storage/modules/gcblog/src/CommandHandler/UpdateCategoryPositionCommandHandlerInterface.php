<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\UpdateCategoryPositionCommand;

interface UpdateCategoryPositionCommandHandlerInterface
{
    public function handle(UpdateCategoryPositionCommand $command);
}