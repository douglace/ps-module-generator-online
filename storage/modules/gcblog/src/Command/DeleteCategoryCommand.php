<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Command\CategoryIdentifierCommandInterface;
use Dilios\Gcblog\ValueObject\CategoryId;

final class DeleteCategoryCommand implements CategoryIdentifierCommandInterface
{
    use CategoryIdentifierCommandTrait;
}