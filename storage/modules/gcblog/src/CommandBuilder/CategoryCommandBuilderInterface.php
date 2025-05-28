<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandBuilder;

use Dilios\Gcblog\Command\AddCategoryCommand;
use Dilios\Gcblog\Command\EditCategoryCommand;
use Dilios\Gcblog\ValueObject\CategoryId;

interface CategoryCommandBuilderInterface
{

    /**
     * Create new Category command Add
     * @param array $data
     * @return mixed
     */
    public function buildAddCommand(array $data): AddCategoryCommand;

    public function buildEditCommand(CategoryId $categoryId, array $data): EditCategoryCommand;
}