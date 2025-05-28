<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Command;

final class EditCategoryCommand extends AbstractCategoryCommand implements CategoryIdentifierCommandInterface
{
    use CategoryIdentifierCommandTrait;
}
