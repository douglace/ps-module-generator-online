<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\ValueObject\ArticleId;

interface ArticleIdentifierCommandInterface
{
    public function getArticleId(): ArticleId;
}