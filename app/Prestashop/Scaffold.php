<?php

namespace App\Prestashop;

use App\Prestashop\Scaffold\V1778_9\Main as MainV1778_9;


class Scaffold
{
    private $_scaffold = [
        '1.7.7.8_9' => MainV1778_9::class
    ];

    public function getScaffold(string $version = '1.7.7.8_9'): string
    {
        return $this->_scaffold[$version];
    }
}
