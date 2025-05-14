<?php

namespace App\Prestashop\Scaffold\V1778_9;

use App\Prestashop\Query\Query;

trait ModuleTrait
{
    public function __construct(private Query $query) {}

    public function getStubs(): array
    {
        return [];
    }
}
