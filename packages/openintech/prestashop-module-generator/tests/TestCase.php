<?php

namespace OpenInTech\PrestashopModuleGenerator\Tests;

use OpenInTech\PrestashopModuleGenerator\PrestashopModuleGeneratorServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            PrestashopModuleGeneratorServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('prestashop-generator.output_path', sys_get_temp_dir() . '/ps-generator-tests');
        $app['config']->set('prestashop-generator.temp_path', sys_get_temp_dir() . '/ps-generator-temp');
    }

    protected function tearDown(): void
    {
        $this->cleanupTempDirs();
        parent::tearDown();
    }

    private function cleanupTempDirs(): void
    {
        $dirs = [
            sys_get_temp_dir() . '/ps-generator-tests',
            sys_get_temp_dir() . '/ps-generator-temp',
        ];

        foreach ($dirs as $dir) {
            if (is_dir($dir)) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::CHILD_FIRST
                );

                foreach ($files as $file) {
                    if ($file->isDir()) {
                        rmdir($file->getRealPath());
                    } else {
                        unlink($file->getRealPath());
                    }
                }

                rmdir($dir);
            }
        }
    }
}
