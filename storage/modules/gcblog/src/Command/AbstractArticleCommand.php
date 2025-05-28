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
     * @return string[]
     */
    public function getTitle(): array
    {
        return $this->title;
    }



        /**
     * @param string[] $title
     */
    public function setTitle(array $title): ArticleCommandInterface
    {
        $this->title = $title;
        return $this;
    }



}