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


}