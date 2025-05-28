<?php

namespace Dilios\Gcblog\Command;

interface ArticleCommandInterface
{
        /**
     * @return string[]
     */
    public function getTitle(): array;

    /**
     * @param string[] $title
     * @return ArticleCommandInterface
     */
    public function setTitle(array $title): ArticleCommandInterface;

    /**
     * @return string[]
     */
    public function getDescription(): array;

    /**
     * @param string[] $description
     * @return ArticleCommandInterface
     */
    public function setDescription(array $description): ArticleCommandInterface;

    /**
     * @return string[]
     */
    public function getDescription_short(): array;

    /**
     * @param string[] $description_short
     * @return ArticleCommandInterface
     */
    public function setDescription_short(array $description_short): ArticleCommandInterface;

    /**
     * @return bool
     */
    public function getActive();

    /**
     * @param bool $active
     * @return ArticleCommandInterface
     */
    public function setActive($active): ArticleCommandInterface;


}