<?php

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;
use OpenInTech\PrestashopModuleGenerator\Exceptions\InvalidConfigException;

it('creates ModuleConfig from array', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'TestAuthor',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    expect($config->getModuleName())->toBe('testmodule');
    expect($config->getAuthorName())->toBe('TestAuthor');
    expect($config->getVersion())->toBe('9');
});

it('creates ModuleConfig from JSON file', function () {
    $path = dirname(__DIR__, 2) . '/examples/minimal-module.json';
    $config = ModuleConfig::fromJsonFile($path);

    expect($config->getModuleName())->toBe('mymodule');
    expect($config->getAuthorName())->toBe('Douglace');
});

it('throws on missing JSON file', function () {
    ModuleConfig::fromJsonFile('/nonexistent/file.json');
})->throws(InvalidConfigException::class);

it('returns correct module path', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ], ['output_path' => '/tmp/test-output']);

    expect($config->getModulePath())->toBe('/tmp/test-output/testmodule');
});

it('returns correct stub path', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ], ['stubs_path' => '/custom/stubs']);

    expect($config->getStubPath())->toBe('/custom/stubs/9/');
});

it('validates successfully with valid data', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'displayName' => 'Test Module',
        'description' => 'A test module for validation',
        'prestashopVersion' => '9',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    $config->validate();
    expect(true)->toBeTrue();
});

it('throws on invalid module name', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'ab',
        'authorName' => 'Author',
        'displayName' => 'Test Module',
        'description' => 'A test module for validation',
        'prestashopVersion' => '9',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    $config->validate();
})->throws(InvalidConfigException::class);

it('returns toArray with string transformations', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'myTestModule',
        'authorName' => 'testAuthor',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    $array = $config->toArray();

    expect($array)->toHaveKeys([
        'moduleName', 'ModuleName', 'moduleNameCamelCase', 'moduleNameSnakeCase',
        'authorName', 'AuthorName', 'authorNameCamelCase',
    ]);
});

it('detects entities correctly', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'entities' => [
            ['id' => '1', 'name' => 'Product', 'fields' => []],
        ],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    expect($config->getEntities())->toHaveCount(1);
    expect($config->hasDatabase())->toBeTrue();
});

it('finds entity by id', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'entities' => [
            ['id' => '1', 'name' => 'Article', 'fields' => []],
            ['id' => '2', 'name' => 'Category', 'fields' => []],
        ],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    $entity = $config->getEntityById('2');
    expect($entity['name'])->toBe('Category');
});

it('detects hooks and features', function () {
    $config = ModuleConfig::fromArray([
        'moduleName' => 'testmodule',
        'authorName' => 'Author',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [['id' => '1', 'name' => 'displayHome', 'isCustom' => false]],
        'features' => [],
    ]);

    expect($config->hasHooks())->toBeTrue();
    expect($config->hasFeatures())->toBeFalse();
});
