<?php

declare(strict_types=1);

namespace Yateo\Yatepress\CommandBuilder;

use Yateo\Yatepress\Command\AddPressCommand;
use Yateo\Yatepress\Command\EditPressCommand;
use Yateo\Yatepress\ValueObject\PressId;

interface PressCommandBuilderInterface
{

    /**
     * Create new Press command Add
     * @param array $data
     * @return mixed
     */
    public function buildAddCommand(array $data): AddPressCommand;

    public function buildEditCommand(PressId $pressId, array $data): EditPressCommand;
}