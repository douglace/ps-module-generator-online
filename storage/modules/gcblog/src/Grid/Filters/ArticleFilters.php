<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Grid\Filters;

use PrestaShop\PrestaShop\Core\Search\Filters;
use Dilios\Gcblog\Grid\Definition\Factory\ArticleDefinitionFactory;

class ArticleFilters extends Filters
{
    protected $filterId = ArticleDefinitionFactory::GRID_ID;

    /**
     * {@inheritdoc}
     */
    public static function getDefaults()
    {
        return [
            'limit' => 10,
            'offset' => 0,
            'orderBy' => 'gcblog_article_id',
            'sortOrder' => 'asc',
            'filters' => [],
        ];
    }
}
