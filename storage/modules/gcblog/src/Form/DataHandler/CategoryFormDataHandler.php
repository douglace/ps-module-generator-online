<?php

namespace Dilios\Gcblog\Form\DataHandler;

use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataHandler\FormDataHandlerInterface;
use PrestaShop\PrestaShop\Core\CommandBus\CommandBusInterface;
use Dilios\Gcblog\CommandBuilder\CategoryCommandBuilderInterface;
use Dilios\Gcblog\ValueObject\CategoryId;


class CategoryFormDataHandler implements FormDataHandlerInterface
{
    /**
     * @var CommandBusInterface
     */
    private $commandBus;

    /**
     * @var CategoryCommandBuilderInterface
     */
    private $builder;

    /**
     * @param CommandBusInterface $commandBus
     */
    public function __construct(
        CommandBusInterface $commandBus,
        CategoryCommandBuilderInterface $builder
    )
    {
        $this->commandBus = $commandBus;
        $this->builder = $builder;
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data)
    {
        $command = $this->builder->buildAddCommand($data);

        $categoryId = $this->commandBus->handle($command);

        return $categoryId;
    }

    /**
     * @param int $categoryId
     * @param array $data
     * @return mixed
     * @throws \Dilios\Gcblog\Exception\InvalidCategoryIdException
     */
    public function update($categoryId, array $data)
    {
        $command = $this->builder->buildEditCommand(new CategoryId($categoryId), $data);
        $categoryId = $this->commandBus->handle($command);
        return $categoryId;
    }

}