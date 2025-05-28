<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Command;

final class EditArticleCommand extends AbstractArticleCommand implements ArticleIdentifierCommandInterface
{
    use ArticleIdentifierCommandTrait;
}
