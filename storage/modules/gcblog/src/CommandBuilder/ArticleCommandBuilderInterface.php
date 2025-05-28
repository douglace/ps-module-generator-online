<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandBuilder;

use Dilios\Gcblog\Command\AddArticleCommand;
use Dilios\Gcblog\Command\EditArticleCommand;
use Dilios\Gcblog\ValueObject\ArticleId;

interface ArticleCommandBuilderInterface
{

    /**
     * Create new Article command Add
     * @param array $data
     * @return mixed
     */
    public function buildAddCommand(array $data): AddArticleCommand;

    public function buildEditCommand(ArticleId $articleId, array $data): EditArticleCommand;
}