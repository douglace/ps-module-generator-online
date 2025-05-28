<?php

namespace Dilios\Gcblog\Query;

use Dilios\Gcblog\Exception\InvalidArticleIdException;
use Dilios\Gcblog\ValueObject\ArticleId;

class GetArticleState
{
    /**
     * @var ArticleId
     */
    private $articleId;

    /**
     * @param int $articleId
     * @throws InvalidArticleIdException
     */
    public function __construct($articleId)
    {
        $this->articleId = new ArticleId($articleId);
    }

    /**
     * @return ArticleId
     */
    public function getArticleId(): ArticleId
    {
        return $this->articleId;
    }
}
