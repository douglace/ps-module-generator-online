<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\EditArticleCommand;
use Dilios\Gcblog\ValueObject\ArticleId;

interface EditArticleCommandHandlerInterface
{
    public function handle(EditArticleCommand $command): ArticleId;
}