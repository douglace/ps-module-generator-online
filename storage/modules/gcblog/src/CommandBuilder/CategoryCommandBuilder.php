<?php

namespace Dilios\Gcblog\CommandBuilder;

use Dilios\Gcblog\Command\AddCategoryCommand;
use Dilios\Gcblog\Command\CategoryCommandInterface;
use Dilios\Gcblog\Command\EditCategoryCommand;
use Dilios\Gcblog\ValueObject\CategoryId;

class CategoryCommandBuilder implements CategoryCommandBuilderInterface
{
    public function buildAddCommand(array $data): AddCategoryCommand
    {
        $command = new AddCategoryCommand();
        $this->build($command, $data);
        return $command;
    }

    public function buildEditCommand(CategoryId $categoryId, array $data): EditCategoryCommand
    {
        $command = new EditCategoryCommand($categoryId);
        $this->build($command, $data);
        return $command;
    }

    /**
     * @param CategoryCommandInterface $command
     * @param array $data
     * @return void
     */
    private function build(CategoryCommandInterface $command, array $data)
    {
        if (isset($data['name'])) {
            $command->setName($data['name']);
        }

if (isset($data['description'])) {
            $command->setDescription($data['description']);
        }

if (isset($data['active'])) {
            $command->setActive((bool) $data['active']);
        }

if (isset($data['position'])) {
            $command->setPosition((int) $data['position']);
        }
    }
}