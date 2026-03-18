<?php

return [
    'output_path' => storage_path('prestashop-modules'),

    'stubs_path' => null, // null = use package stubs

    'default_version' => '1.7.7.8_9',

    'default_author' => 'Douglace',

    'cleanup_after_zip' => true,

    'temp_path' => storage_path('temp'),

    'scaffolds' => [
        '1.7.7.8_9' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Main::class,
    ],

    'routes' => [
        'enabled' => true,
        'prefix' => 'prestashop-generator',
        'middleware' => ['web'],
    ],
];
