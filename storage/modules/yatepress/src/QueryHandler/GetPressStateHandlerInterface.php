<?php

namespace Yateo\Yatepress\QueryHandler;

use Yateo\Yatepress\Query\GetPressState;

interface GetPressStateHandlerInterface
{
    /**
     * @param GetPressState $query
     *
     * @return bool
     */
    public function handle(GetPressState $query);
}
