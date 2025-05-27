<?php

namespace Yateo\Yatepress\Form\DataHandler;

use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataHandler\FormDataHandlerInterface;
use PrestaShop\PrestaShop\Core\CommandBus\CommandBusInterface;
use Yateo\Yatepress\CommandBuilder\PressCommandBuilderInterface;
use Yateo\Yatepress\ValueObject\PressId;


class PressFormDataHandler implements FormDataHandlerInterface
{
    /**
     * @var CommandBusInterface
     */
    private $commandBus;

    /**
     * @var PressCommandBuilderInterface
     */
    private $builder;

    /**
     * @param CommandBusInterface $commandBus
     */
    public function __construct(
        CommandBusInterface $commandBus,
        PressCommandBuilderInterface $builder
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

        $pressId = $this->commandBus->handle($command);

        return $pressId;
    }

    /**
     * @param int $pressId
     * @param array $data
     * @return mixed
     * @throws \Yateo\Yatepress\Exception\InvalidPressIdException
     */
    public function update($pressId, array $data)
    {
        $command = $this->builder->buildEditCommand(new PressId($pressId), $data);
        $pressId = $this->commandBus->handle($command);
        return $pressId;
    }

}