<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Exception\InvalidArticleIdException;
use Dilios\Gcblog\ValueObject\ArticleId;

trait ArticleIdentifierCommandTrait
{
    /**
     * @var ArticleId
     */
    private $articleId;

    /**
     * @param ArticleId $articleId
     * @throws InvalidArticleIdException
     */
    public function __construct($articleId)
    {
        if(is_int($articleId)) {
            $articleId = new ArticleId($articleId);
        } elseif (!($articleId instanceof ArticleId)) {
            throw new InvalidArticleIdException("The article Id is invalid");
        }
        $this->espritPressId = $espritPressId;
    }

    public function getArticleId(): ArticleId
    {
        return $this->articleId;
    }
}