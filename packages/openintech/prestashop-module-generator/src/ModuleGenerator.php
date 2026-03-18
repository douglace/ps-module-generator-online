<?php

namespace OpenInTech\PrestashopModuleGenerator;

use ZipArchive;
use OpenInTech\PrestashopModuleGenerator\Exceptions\GenerationException;

class ModuleGenerator
{
    public function __construct(private ScaffoldRegistry $registry) {}

    public function generate(ModuleConfig $config): GenerationResult
    {
        $builder = new Builder($config, $this->registry);
        $builder->build();

        $zipPath = $this->zip($config);

        if (config('prestashop-generator.cleanup_after_zip', true)) {
            $this->cleanup($config->getModulePath());
        }

        return new GenerationResult(
            modulePath: $config->getModulePath(),
            zipPath: $zipPath,
            moduleName: $config->getModuleName(),
        );
    }

    public function generateFromArray(array $data, array $overrideConfig = []): GenerationResult
    {
        $config = ModuleConfig::fromArray($data, $overrideConfig);
        $config->validate();

        return $this->generate($config);
    }

    public function generateFromJsonFile(string $path, array $overrideConfig = []): GenerationResult
    {
        $config = ModuleConfig::fromJsonFile($path, $overrideConfig);
        $config->validate();

        return $this->generate($config);
    }

    private function zip(ModuleConfig $config): string
    {
        $fullPath = $config->getModulePath();

        if (!file_exists($fullPath) || !is_dir($fullPath)) {
            throw new GenerationException("Module directory not found: {$fullPath}");
        }

        $tempPath = config('prestashop-generator.temp_path', storage_path('temp'));

        if (!is_dir($tempPath)) {
            if (!mkdir($tempPath, 0775, true) && !is_dir($tempPath)) {
                throw new GenerationException("Cannot create temp directory: {$tempPath}");
            }
        }

        $zipFileName = basename($config->getModuleName()) . '.zip';
        $zipFilePath = $tempPath . '/' . $zipFileName;

        $zip = new ZipArchive();

        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new GenerationException("Cannot create zip archive: {$zipFilePath}");
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($fullPath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($fullPath) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }

        $zip->close();

        return $zipFilePath;
    }

    private function cleanup(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($files as $file) {
            if ($file->isDir()) {
                rmdir($file->getRealPath());
            } else {
                unlink($file->getRealPath());
            }
        }

        rmdir($path);
    }
}
