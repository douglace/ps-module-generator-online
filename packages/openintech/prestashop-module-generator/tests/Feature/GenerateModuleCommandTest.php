<?php

use function Pest\Laravel\artisan;

it('generates module from config file', function () {
    $configPath = dirname(__DIR__, 2) . '/examples/minimal-module.json';

    artisan('prestashop:generate', ['--config' => $configPath])
        ->assertSuccessful();
});

it('fails with nonexistent config file', function () {
    artisan('prestashop:generate', ['--config' => '/nonexistent/file.json'])
        ->assertFailed();
});

it('generates module with name and author options', function () {
    artisan('prestashop:generate', [
        '--name' => 'climodule',
        '--author' => 'CLIAuthor',
    ])->assertSuccessful();
});
