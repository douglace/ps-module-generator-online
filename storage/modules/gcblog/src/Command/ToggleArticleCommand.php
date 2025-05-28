<?php

namespace Dilios\Gcblog\Command;

use Dilios\Gcblog\Command\EspritPressIdentifierCommandInterface;
use Dilios\Gcblog\Exception\CannotToggleEspritPressException;
use Dilios\Gcblog\Exception\InvalidEspritPressIdException;
use Dilios\Gcblog\ValueObject\EspritPressId;

final class ToggleArticleCommand implements ArticleIdentifierCommandInterface
{
    use ArticleIdentifierCommandTrait;

    /**
     * @var boolean
     */
    private $active;

    /**
     * @param ArticleId|int $articleId
     * @throws InvalidArticleIdException
     * @throws CannotToggleArticleException
     */
    public function __construct($articleId, $active)
    {
        if(is_int($articleId)) {
            $articleId = new ArticleId($articleId);
        } elseif (!($articleId instanceof ArticleId)) {
            throw new CannotToggleArticleException("The article Id is invalid");
        }
        $this->articleId = $articleId;
        $this->active = $active;
    }

    /**
     * Get the value of active
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * Set the value of active
     */
    public function setActive($active): self
    {
        $this->active = $active;

        return $this;
    }
}