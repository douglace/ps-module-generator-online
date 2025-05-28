<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Command;

abstract class AbstractArticleCommand implements ArticleCommandInterface
{
   
        /**
     * @var string[]
     */
    private $title;

    /**
     * @var string[]
     */
    private $description;

    /**
     * @var string[]
     */
    private $description_short;

    /**
     * @var bool
     */
    private $active;



        /**
     * @return string[]
     */
    public function getTitle(): array
    {
        return $this->title;
    }

    /**
     * @return string[]
     */
    public function getDescription(): array
    {
        return $this->description;
    }

    /**
     * @return string[]
     */
    public function getDescription_short(): array
    {
        return $this->description_short;
    }

    /**
     * @return bool
     */
    public function getActive()
    {
        return $this->active;
    }



        /**
     * @param string[] $title
     */
    public function setTitle(array $title): ArticleCommandInterface
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @param string[] $description
     */
    public function setDescription(array $description): ArticleCommandInterface
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @param string[] $description_short
     */
    public function setDescription_short(array $description_short): ArticleCommandInterface
    {
        $this->description_short = $description_short;
        return $this;
    }

    /**
     * @param bool $active
     */
    public function setActive($active): ArticleCommandInterface
    {
        $this->active = $active;
        return $this;
    }



}