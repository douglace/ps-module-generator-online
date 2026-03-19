<?php

namespace {{ AuthorName }}\Module\{{ ModuleName }}\CommandHandler;

use {{ AuthorName }}\Module\{{ ModuleName }}\Command\Delete{{ EntityName }}Command;

interface Delete{{ EntityName }}CommandHandlerInterface
{
    public function handle(Delete{{ EntityName }}Command $command);
}