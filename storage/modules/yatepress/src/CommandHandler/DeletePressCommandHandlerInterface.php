<?php

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Command\DeletePressCommand;

interface DeletePressCommandHandlerInterface
{
    public function handle(DeletePressCommand $command);
}