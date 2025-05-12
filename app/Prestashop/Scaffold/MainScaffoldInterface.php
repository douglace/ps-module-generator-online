<?php

namespace App\Prestashop\Scaffold;

use App\Prestashop\Stub;

interface MainScaffoldInterface
{
    /**
     * @return Stub[]
     */
    public function handle(): array;
}
