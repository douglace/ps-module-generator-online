<?php

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Command\AddArticleCommand;
use Dilios\Gcblog\ValueObject\ArticleId;

interface AddArticleCommandHandlerInterface
{
    public function handle(AddArticleCommand $command): ArticleId;
}