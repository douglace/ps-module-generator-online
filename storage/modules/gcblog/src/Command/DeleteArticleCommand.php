<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Command\ArticleIdentifierCommandInterface;
use Dilios\Gcblog\ValueObject\ArticleId;

final class DeleteArticleCommand implements ArticleIdentifierCommandInterface
{
    use ArticleIdentifierCommandTrait;
}