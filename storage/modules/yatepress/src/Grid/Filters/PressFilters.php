<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Grid\Filters;

use PrestaShop\PrestaShop\Core\Search\Filters;
use Yateo\Yatepress\Grid\Definition\Factory\PressDefinitionFactory;

class PressFilters extends Filters
{
    protected $filterId = PressDefinitionFactory::GRID_ID;

    /**
     * {@inheritdoc}
     */
    public static function getDefaults()
    {
        return [
            'limit' => 10,
            'offset' => 0,
            'orderBy' => 'press_id',
            'sortOrder' => 'asc',
            'filters' => [],
        ];
    }
}
