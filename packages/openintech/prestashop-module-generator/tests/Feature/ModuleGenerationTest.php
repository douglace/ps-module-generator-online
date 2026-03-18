<?php

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;
use OpenInTech\PrestashopModuleGenerator\ScaffoldRegistry;
use OpenInTech\PrestashopModuleGenerator\GenerationResult;

it('generates a minimal module', function () {
    $generator = app(ModuleGenerator::class);

    $result = $generator->generateFromArray([
        'moduleName' => 'testminimal',
        'authorName' => 'TestAuthor',
        'entities' => [],
        'adminControllers' => [],
        'frontControllers' => [],
        'tables' => [],
        'hooks' => [],
        'features' => [],
    ]);

    expect($result)->toBeInstanceOf(GenerationResult::class);
    expect($result->moduleName)->toBe('testminimal');
    expect($result->zipPath)->toEndWith('.zip');
    expect(file_exists($result->zipPath))->toBeTrue();

    // Verify ZIP contents
    $zip = new ZipArchive();
    $zip->open($result->zipPath);
    $fileCount = $zip->numFiles;
    $zip->close();

    expect($fileCount)->toBeGreaterThan(0);

    // Cleanup
    @unlink($result->zipPath);
});

it('generates a module from JSON file', function () {
    $generator = app(ModuleGenerator::class);
    $configPath = dirname(__DIR__, 2) . '/examples/minimal-module.json';

    $result = $generator->generateFromJsonFile($configPath);

    expect($result)->toBeInstanceOf(GenerationResult::class);
    expect($result->moduleName)->toBe('mymodule');
    expect(file_exists($result->zipPath))->toBeTrue();

    // Cleanup
    @unlink($result->zipPath);
});

it('generates a full module with entities and controllers', function () {
    $generator = app(ModuleGenerator::class);
    $configPath = dirname(__DIR__, 2) . '/examples/full-module.json';

    $result = $generator->generateFromJsonFile($configPath);

    expect($result)->toBeInstanceOf(GenerationResult::class);
    expect($result->moduleName)->toBe('myblogmodule');
    expect(file_exists($result->zipPath))->toBeTrue();

    // Verify ZIP has expected files
    $zip = new ZipArchive();
    $zip->open($result->zipPath);

    $files = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $files[] = $zip->getNameIndex($i);
    }

    $zip->close();

    // Check for main module file
    expect($files)->toContain('myblogmodule.php');
    expect($files)->toContain('composer.json');
    expect($files)->toContain('README.md');

    // Cleanup
    @unlink($result->zipPath);
});
