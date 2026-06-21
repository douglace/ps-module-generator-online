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

        $this->installComposerDependencies($config->getModulePath());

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

    private function installComposerDependencies(string $modulePath): void
    {
        $composerJson = $modulePath . '/composer.json';

        if (!file_exists($composerJson)) {
            return;
        }

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        // best-effort : si composer n'est pas disponible dans l'environnement
        // (ex. PHP-FPM sans composer dans le PATH), on n'échoue PAS la génération.
        // Le `@` évite que le warning posix_spawn ne soit converti en exception (500).
        $process = @proc_open(
            ['composer', 'install', '--no-dev', '--no-interaction', '--optimize-autoloader', '--no-scripts'],
            $descriptors,
            $pipes,
            $modulePath,
        );

        if (!is_resource($process)) {
            logger()->warning('Composer introuvable : dépendances non installées pour le module généré (best-effort)', [
                'path' => $modulePath,
            ]);
            return;
        }

        fclose($pipes[0]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            logger()->warning('Composer install failed for generated module', [
                'path' => $modulePath,
                'exit_code' => $exitCode,
                'stderr' => $stderr,
            ]);
        }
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

        $moduleName = basename($config->getModuleName());

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($fullPath) + 1);
                // PrestaShop expects files inside a top-level modulename/ directory
                $zip->addFile($filePath, $moduleName . '/' . $relativePath);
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
