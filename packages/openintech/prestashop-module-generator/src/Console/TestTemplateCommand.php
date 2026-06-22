<?php

namespace OpenInTech\PrestashopModuleGenerator\Console;

use Illuminate\Console\Command;
use OpenInTech\PrestashopModuleGenerator\Exceptions\GenerationException;
use OpenInTech\PrestashopModuleGenerator\Exceptions\InvalidConfigException;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;

class TestTemplateCommand extends Command
{
    protected $signature = 'prestashop:test-template
                            {--config= : Path to a specific JSON config file to test}
                            {--all : Test all configs in storage/test-configs/}
                            {--ps-version= : Filter by PS version (8 or 9)}
                            {--syntax : Also check PHP syntax of generated files}';

    protected $description = 'Test PrestaShop module generation from template configs';

    private int $passed = 0;

    private int $failed = 0;

    private array $errors = [];

    public function handle(ModuleGenerator $generator): int
    {
        if ($this->option('config')) {
            return $this->testSingleConfig($generator, $this->option('config'));
        }

        if ($this->option('all')) {
            return $this->testAllConfigs($generator);
        }

        $this->error('Please specify --config=path or --all');

        return self::FAILURE;
    }

    private function testAllConfigs(ModuleGenerator $generator): int
    {
        $configDir = storage_path('test-configs');
        if (! is_dir($configDir)) {
            $this->error("Config directory not found: {$configDir}");

            return self::FAILURE;
        }

        $files = glob($configDir.'/*.json');
        if (empty($files)) {
            $this->error('No JSON config files found');

            return self::FAILURE;
        }

        $version = $this->option('ps-version');
        if ($version) {
            $files = array_filter($files, fn ($f) => str_contains(basename($f), "_v{$version}.json"));
        }

        $this->info(sprintf('Testing %d config files...', count($files)));
        $this->newLine();

        foreach ($files as $file) {
            $this->testSingleConfig($generator, $file);
        }

        $this->newLine();
        $this->renderSummary();

        return $this->failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function testSingleConfig(ModuleGenerator $generator, string $configPath): int
    {
        $name = basename($configPath, '.json');

        if (! file_exists($configPath)) {
            $this->failTest($name, "Config file not found: {$configPath}");

            return self::FAILURE;
        }

        // Step 1: Generate
        try {
            $result = $generator->generateFromJsonFile($configPath);
        } catch (InvalidConfigException $e) {
            $this->failTest($name, "Invalid config: {$e->getMessage()}");

            return self::FAILURE;
        } catch (GenerationException $e) {
            $this->failTest($name, "Generation failed: {$e->getMessage()}");

            return self::FAILURE;
        }

        // Step 2: Verify ZIP exists
        if (! file_exists($result->zipPath)) {
            $this->failTest($name, "ZIP not created at: {$result->zipPath}");

            return self::FAILURE;
        }

        // Step 3: Verify ZIP contents
        $zip = new \ZipArchive;
        if ($zip->open($result->zipPath) !== true) {
            $this->failTest($name, "Cannot open ZIP: {$result->zipPath}");

            return self::FAILURE;
        }

        $fileCount = $zip->numFiles;
        $zipFiles = [];
        for ($i = 0; $i < $fileCount; $i++) {
            $zipFiles[] = $zip->getNameIndex($i);
        }

        // Step 4: Verify essential files
        $config = json_decode(file_get_contents($configPath), true);
        $moduleName = $config['moduleName'] ?? 'unknown';
        $essentialChecks = $this->verifyEssentialFiles($moduleName, $zipFiles, $config);

        if (! empty($essentialChecks)) {
            $zip->close();
            $this->failTest($name, implode('; ', $essentialChecks));

            return self::FAILURE;
        }

        // Step 5: PHP syntax check (optional)
        if ($this->option('syntax')) {
            $syntaxErrors = $this->checkPhpSyntax($zip);
            if (! empty($syntaxErrors)) {
                $zip->close();
                $this->failTest($name, 'Syntax errors: '.implode('; ', array_slice($syntaxErrors, 0, 3)));

                return self::FAILURE;
            }
        }

        $zip->close();
        $this->passTest($name, "{$fileCount} files");

        return self::SUCCESS;
    }

    private function verifyEssentialFiles(string $moduleName, array $zipFiles, array $config): array
    {
        $errors = [];

        if (! in_array("{$moduleName}/{$moduleName}.php", $zipFiles)) {
            $errors[] = "Missing main module file: {$moduleName}.php";
        }

        if (! in_array("{$moduleName}/composer.json", $zipFiles)) {
            $errors[] = 'Missing composer.json';
        }

        $hasEntities = ! empty($config['entities']);
        $hasHooks = ! empty($config['hooks']);
        $hasControllers = ! empty($config['adminControllers']);

        if ($hasHooks || $hasEntities || $hasControllers) {
            if (! in_array("{$moduleName}/src/Install/Installer.php", $zipFiles)) {
                $errors[] = 'Missing Installer.php';
            }
        }

        foreach ($config['entities'] ?? [] as $entity) {
            $entityName = ucfirst($moduleName).ucfirst($entity['name']);
            $entityFile = "{$moduleName}/src/Entity/{$entityName}.php";
            if (! in_array($entityFile, $zipFiles)) {
                $errors[] = "Missing entity: {$entityFile}";
            }
        }

        if ($hasEntities || ! empty($config['tables']) || ! empty($config['features'])) {
            if (! in_array("{$moduleName}/src/Install/Database.php", $zipFiles)) {
                $errors[] = 'Missing Database.php (module has entities/tables/features)';
            }
        }

        return $errors;
    }

    private function checkPhpSyntax(\ZipArchive $zip): array
    {
        $errors = [];
        $tempDir = sys_get_temp_dir().'/ps_syntax_check_'.uniqid();
        @mkdir($tempDir, 0755, true);

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $filename = $zip->getNameIndex($i);
            if (! str_ends_with($filename, '.php')) {
                continue;
            }

            $content = $zip->getFromIndex($i);
            $tempFile = $tempDir.'/'.basename($filename).'_'.$i.'.php';
            file_put_contents($tempFile, $content);

            $output = [];
            $returnCode = 0;
            // php -l is safe: it only parses the file, no execution
            $escapedPath = escapeshellarg($tempFile);
            $result = shell_exec("php -l {$escapedPath} 2>&1");

            if ($result && ! str_contains($result, 'No syntax errors')) {
                $errors[] = basename($filename).': '.trim($result);
            }

            @unlink($tempFile);
        }

        // Cleanup temp dir
        @rmdir($tempDir);

        return $errors;
    }

    private function passTest(string $name, string $details = ''): void
    {
        $this->passed++;
        $suffix = $details ? " ({$details})" : '';
        $this->line("  <fg=green>✓</> {$name}{$suffix}");
    }

    private function failTest(string $name, string $reason): void
    {
        $this->failed++;
        $this->errors[$name] = $reason;
        $this->line("  <fg=red>✗</> {$name}");
        $this->line("    <fg=red>{$reason}</>");
    }

    private function renderSummary(): void
    {
        $total = $this->passed + $this->failed;
        $this->info("Results: {$this->passed}/{$total} passed, {$this->failed} failed");

        if ($this->failed > 0) {
            $this->newLine();
            $this->error('Failed tests:');
            foreach ($this->errors as $name => $reason) {
                $this->line("  - {$name}: {$reason}");
            }
        }
    }
}
