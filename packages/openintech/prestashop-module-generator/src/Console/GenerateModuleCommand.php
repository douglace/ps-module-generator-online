<?php

namespace OpenInTech\PrestashopModuleGenerator\Console;

use Illuminate\Console\Command;
use OpenInTech\PrestashopModuleGenerator\ModuleConfig;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;
use OpenInTech\PrestashopModuleGenerator\Exceptions\GenerationException;
use OpenInTech\PrestashopModuleGenerator\Exceptions\InvalidConfigException;

class GenerateModuleCommand extends Command
{
    protected $signature = 'prestashop:generate
                            {--config= : Path to a JSON configuration file}
                            {--name= : Module name (interactive mode)}
                            {--author= : Author name (interactive mode)}';

    protected $description = 'Generate a PrestaShop module';

    public function handle(ModuleGenerator $generator): int
    {
        $configPath = $this->option('config');

        if ($configPath) {
            return $this->generateFromFile($generator, $configPath);
        }

        return $this->generateInteractive($generator);
    }

    private function generateFromFile(ModuleGenerator $generator, string $configPath): int
    {
        if (!file_exists($configPath)) {
            $this->error("Configuration file not found: {$configPath}");
            return self::FAILURE;
        }

        $this->info("Generating module from: {$configPath}");

        try {
            $result = $generator->generateFromJsonFile($configPath);
            $this->info("Module generated successfully!");
            $this->info("ZIP: {$result->zipPath}");
            return self::SUCCESS;
        } catch (InvalidConfigException $e) {
            $this->error("Invalid configuration: {$e->getMessage()}");
            return self::FAILURE;
        } catch (GenerationException $e) {
            $this->error("Generation failed: {$e->getMessage()}");
            return self::FAILURE;
        }
    }

    private function generateInteractive(ModuleGenerator $generator): int
    {
        $moduleName = $this->option('name') ?? $this->ask('Module name');
        $authorName = $this->option('author') ?? $this->ask('Author name', config('prestashop-generator.default_author', 'Dilios'));

        $data = [
            'moduleName' => $moduleName,
            'authorName' => $authorName,
            'entities' => [],
            'adminControllers' => [],
            'frontControllers' => [],
            'tables' => [],
            'hooks' => [],
            'features' => [],
        ];

        if ($this->confirm('Add entities?', false)) {
            $data['entities'] = $this->collectEntities();
        }

        if ($this->confirm('Add admin controllers?', false)) {
            $data['adminControllers'] = $this->collectAdminControllers($data['entities']);
        }

        if ($this->confirm('Add hooks?', false)) {
            $data['hooks'] = $this->collectHooks();
        }

        $this->info("Generating module: {$moduleName}...");

        try {
            $result = $generator->generateFromArray($data);
            $this->info("Module generated successfully!");
            $this->info("ZIP: {$result->zipPath}");
            return self::SUCCESS;
        } catch (InvalidConfigException $e) {
            $this->error("Invalid configuration: {$e->getMessage()}");
            return self::FAILURE;
        } catch (GenerationException $e) {
            $this->error("Generation failed: {$e->getMessage()}");
            return self::FAILURE;
        }
    }

    private function collectEntities(): array
    {
        $entities = [];
        $index = 1;

        do {
            $name = $this->ask("Entity #{$index} name");
            if (!$name) {
                break;
            }

            $entity = [
                'id' => (string) $index,
                'name' => $name,
                'isMultilang' => $this->confirm('Multilang?', false),
                'isMultistore' => $this->confirm('Multistore?', false),
                'hasMainImage' => $this->confirm('Has main image?', false),
                'hasSortPosition' => $this->confirm('Has sort position?', false),
                'fields' => $this->collectEntityFields(),
            ];

            $entities[] = $entity;
            $index++;
        } while ($this->confirm('Add another entity?', false));

        return $entities;
    }

    private function collectEntityFields(): array
    {
        $fields = [];
        $index = 1;

        do {
            $name = $this->ask("  Field #{$index} name");
            if (!$name) {
                break;
            }

            $type = $this->choice(
                "  Field #{$index} type",
                ['string', 'text', 'html', 'integer', 'decimal', 'boolean', 'date', 'enum'],
                'string'
            );

            $field = [
                'id' => (string) $index,
                'name' => $name,
                'type' => $type,
                'isMultilang' => $this->confirm('  Multilang?', false),
                'isRichText' => $type === 'html',
            ];

            if ($type === 'enum') {
                $field['enumValues'] = $this->ask('  Enum values (comma separated)');
            }

            $fields[] = $field;
            $index++;
        } while ($this->confirm('  Add another field?', true));

        return $fields;
    }

    private function collectAdminControllers(array $entities): array
    {
        $controllers = [];
        $index = 1;

        do {
            $name = $this->ask("Controller #{$index} name");
            if (!$name) {
                break;
            }

            $controller = [
                'id' => (string) $index,
                'name' => $name,
                'linkedToEntity' => false,
                'entityId' => null,
                'isConfigController' => false,
                'configFields' => [],
            ];

            if (!empty($entities) && $this->confirm('Link to entity?', true)) {
                $entityNames = array_column($entities, 'name');
                $chosen = $this->choice('Which entity?', $entityNames);
                $chosenIndex = array_search($chosen, $entityNames);
                $controller['linkedToEntity'] = true;
                $controller['entityId'] = $entities[$chosenIndex]['id'];
            } elseif ($this->confirm('Is config controller?', false)) {
                $controller['isConfigController'] = true;
            }

            $controllers[] = $controller;
            $index++;
        } while ($this->confirm('Add another controller?', false));

        return $controllers;
    }

    private function collectHooks(): array
    {
        $hooks = [];
        $index = 1;

        do {
            $name = $this->ask("Hook #{$index} name");
            if (!$name) {
                break;
            }

            $hooks[] = [
                'id' => (string) $index,
                'name' => $name,
                'isCustom' => $this->confirm('Custom hook?', true),
                'displayEntity' => false,
                'entityId' => null,
            ];
            $index++;
        } while ($this->confirm('Add another hook?', false));

        return $hooks;
    }
}
