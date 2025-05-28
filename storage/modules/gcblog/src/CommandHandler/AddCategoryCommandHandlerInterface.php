<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\AddCategoryCommand;
use Dilios\Gcblog\ValueObject\CategoryId;

interface AddCategoryCommandHandlerInterface
{
    public function handle(AddCategoryCommand $command): CategoryId;
}