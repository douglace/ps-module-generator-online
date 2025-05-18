<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\EditPressCommand;
use Yateo\Yatepress\ValueObject\PressId;

interface EditPressCommandHandlerInterface
{
    public function handle(EditPressCommand $command): PressId;
}