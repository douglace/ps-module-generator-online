<?php

return [
    'output_path' => storage_path('prestashop-modules'),

    'stubs_path' => null, // null = use package stubs

    'default_version' => '9',

    'default_author' => 'Douglace',

    'cleanup_after_zip' => true,

    'temp_path' => storage_path('temp'),

    'scaffolds' => [
        '8' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Main::class,
        '9' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Main::class,
    ],

    'routes' => [
        'enabled' => true,
        'prefix' => 'prestashop-generator',
        'middleware' => ['web'],
    ],
];
