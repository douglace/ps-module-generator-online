<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\AddPressCommand;
use Yateo\Yatepress\ValueObject\PressId;

interface AddPressCommandHandlerInterface
{
    public function handle(AddPressCommand $command): PressId;
}