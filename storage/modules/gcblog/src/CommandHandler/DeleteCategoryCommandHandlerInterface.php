<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\DeleteCategoryCommand;

interface DeleteCategoryCommandHandlerInterface
{
    public function handle(DeleteCategoryCommand $command);
}