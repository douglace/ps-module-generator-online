<?php

namespace {{ AuthorName }}\{{ ModuleName }}\CommandHandler;

use {{ AuthorName }}\{{ ModuleName }}\Command\Delete{{ EntityName }}Command;

interface Delete{{ EntityName }}CommandHandlerInterface
{
    public function handle(Delete{{ EntityName }}Command $command);
}