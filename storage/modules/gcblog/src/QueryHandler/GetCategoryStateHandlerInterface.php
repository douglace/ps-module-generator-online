<?php

namespace Dilios\Gcblog\QueryHandler;

use Dilios\Gcblog\Query\GetCategoryState;

interface GetCategoryStateHandlerInterface
{
    /**
     * @param GetCategoryState $query
     *
     * @return bool
     */
    public function handle(GetCategoryState $query);
}
