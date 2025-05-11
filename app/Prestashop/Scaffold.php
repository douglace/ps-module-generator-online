<?php

namespace App\Prestashop;

class Scaffold
{
    private $_scaffold = [
        '1.7.7.8_9' => [
            'modulename.stub'
        ]
    ];

    public function getScaffold(string $version = '1.7.7.8_9'): array
    {
        return $this->_scaffold[$version];
    }
}
