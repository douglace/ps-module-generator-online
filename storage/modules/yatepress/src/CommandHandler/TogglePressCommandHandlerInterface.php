<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\TogglePressCommand;

interface TogglePressCommandHandlerInterface
{
    public function handle(TogglePressCommand $command);
}