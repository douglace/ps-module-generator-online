<?php

namespace Dilios\Gcblog\QueryHandler;

use Dilios\Gcblog\Query\GetArticleState;

interface GetArticleStateHandlerInterface
{
    /**
     * @param GetArticleState $query
     *
     * @return bool
     */
    public function handle(GetArticleState $query);
}
