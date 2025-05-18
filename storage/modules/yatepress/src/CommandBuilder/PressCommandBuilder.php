<?php

namespace Yateo\Yatepress\CommandBuilder;

use Yateo\Yatepress\Command\AddPressCommand;
use Yateo\Yatepress\Command\PressCommandInterface;
use Yateo\Yatepress\Command\EditPressCommand;
use Yateo\Yatepress\ValueObject\PressId;

class PressCommandBuilder implements PressCommandBuilderInterface
{
    public function buildAddCommand(array $data): AddPressCommand
    {
        $command = new AddPressCommand();
        $this->build($command, $data);
        return $command;
    }

    public function buildEditCommand(PressId $pressId, array $data): EditPressCommand
    {
        $command = new EditPressCommand($pressId);
        $this->build($command, $data);
        return $command;
    }

    /**
     * @param PressCommandInterface $command
     * @param array $data
     * @return void
     */
    private function build(PressCommandInterface $command, array $data)
    {
        if (isset($data['title'])) {
            $command->setTitle($data['title']);
        }

if (isset($data['description'])) {
            $command->setDescription($data['description']);
        }

if (isset($data['active'])) {
            $command->setActive((bool) $data['active']);
        }

if (isset($data['rating'])) {
            $command->setRating((int) $data['rating']);
        }

if (isset($data['position'])) {
            $command->setPosition((int) $data['position']);
        }
    }
}