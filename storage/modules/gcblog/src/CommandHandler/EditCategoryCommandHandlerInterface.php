<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\EditCategoryCommand;
use Dilios\Gcblog\ValueObject\CategoryId;

interface EditCategoryCommandHandlerInterface
{
    public function handle(EditCategoryCommand $command): CategoryId;
}