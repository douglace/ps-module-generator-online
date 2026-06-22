<?php

namespace OpenInTech\PrestashopModuleGenerator;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Exceptions\InvalidConfigException;

class ModuleConfig
{
    private string $moduleName;

    private string $authorName;

    private string $version;

    private string $modulePath;

    private string $stubPath;

    private array $data;

    public function __construct(array $data, array $config = [])
    {
        $this->data = $data;
        $this->moduleName = strtolower($data['moduleName']);
        $this->data['moduleName'] = $this->moduleName;
        $this->authorName = $data['authorName'] ?? config('prestashop-generator.default_author', 'Dilios');
        $this->version = $data['prestashopVersion'] ?? config('prestashop-generator.default_version', '9');

        // Strip API fields when not PS 9
        if ($this->version !== '9') {
            $this->data['entities'] = array_map(function ($entity) {
                unset($entity['exposeApi'], $entity['apiGet'], $entity['apiCreate'], $entity['apiUpdate'], $entity['apiDelete']);

                return $entity;
            }, $this->data['entities'] ?? []);
        }

        $outputPath = $config['output_path'] ?? config('prestashop-generator.output_path', storage_path('prestashop-modules'));
        $this->modulePath = $outputPath.'/'.$this->moduleName;

        $stubsPath = $config['stubs_path'] ?? config('prestashop-generator.stubs_path');
        if ($stubsPath === null) {
            $stubsPath = dirname(__DIR__).'/stubs';
        }
        $this->stubPath = rtrim($stubsPath, '/').'/'.$this->version.'/';
    }

    public static function fromArray(array $data, array $config = []): self
    {
        return new self($data, $config);
    }

    public static function fromJsonFile(string $path, array $config = []): self
    {
        if (! file_exists($path)) {
            throw new InvalidConfigException("Config file not found: {$path}");
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidConfigException('Invalid JSON in config file: '.json_last_error_msg());
        }

        return new self($data, $config);
    }

    public function validate(): void
    {
        $validator = Validator::make($this->data, static::validationRules());

        if ($validator->fails()) {
            throw new InvalidConfigException(
                'Invalid module configuration: '.implode(', ', $validator->errors()->all())
            );
        }

        $errors = [];

        // B5: Referential integrity — controller entityId must reference an existing entity
        $entityIds = collect($this->data['entities'] ?? [])->pluck('id')->all();

        foreach ($this->data['adminControllers'] ?? [] as $i => $ctrl) {
            if (! empty($ctrl['linkedToEntity']) && ! empty($ctrl['entityId'])) {
                if (! in_array($ctrl['entityId'], $entityIds)) {
                    $errors[] = "adminControllers.{$i}.entityId references non-existent entity '{$ctrl['entityId']}'";
                }
            }
        }
        foreach ($this->data['frontControllers'] ?? [] as $i => $ctrl) {
            if (! empty($ctrl['linkedToEntity']) && ! empty($ctrl['entityId'])) {
                if (! in_array($ctrl['entityId'], $entityIds)) {
                    $errors[] = "frontControllers.{$i}.entityId references non-existent entity '{$ctrl['entityId']}'";
                }
            }
        }
        foreach ($this->data['hooks'] ?? [] as $i => $hook) {
            if (! empty($hook['displayEntity']) && ! empty($hook['entityId'])) {
                if (! in_array($hook['entityId'], $entityIds)) {
                    $errors[] = "hooks.{$i}.entityId references non-existent entity '{$hook['entityId']}'";
                }
            }
        }

        // B6: No duplicate names
        $entityNames = collect($this->data['entities'] ?? [])->pluck('name')->filter();
        if ($entityNames->count() !== $entityNames->unique()->count()) {
            $errors[] = 'Duplicate entity names detected';
        }
        $tableNames = collect($this->data['tables'] ?? [])->pluck('name')->filter();
        if ($tableNames->count() !== $tableNames->unique()->count()) {
            $errors[] = 'Duplicate table names detected';
        }
        $hookNames = collect($this->data['hooks'] ?? [])->pluck('name')->filter();
        if ($hookNames->count() !== $hookNames->unique()->count()) {
            $errors[] = 'Duplicate hook names detected';
        }
        $featureNames = collect($this->data['features'] ?? [])->pluck('name')->filter();
        if ($featureNames->count() !== $featureNames->unique()->count()) {
            $errors[] = 'Duplicate feature names detected';
        }

        // B7: Custom hook names must follow PrestaShop convention
        foreach ($this->data['hooks'] ?? [] as $i => $hook) {
            if (! empty($hook['isCustom']) && ! empty($hook['name'])) {
                if (! preg_match('/^(display|action)[A-Z][a-zA-Z0-9]*$/', $hook['name'])) {
                    $errors[] = "hooks.{$i}.name '{$hook['name']}' must start with 'display' or 'action' followed by PascalCase (e.g. displayMyHook)";
                }
            }
        }

        if (! empty($errors)) {
            throw new InvalidConfigException(
                'Invalid module configuration: '.implode(', ', $errors)
            );
        }
    }

    public static function validationRules(): array
    {
        return [
            // B3: Module name must be lowercase, start with a letter
            'moduleName' => 'required|string|min:3|regex:/^[a-z][a-z0-9_]*$/',
            'authorName' => 'required|string|min:1',
            'displayName' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:1000',
            'prestashopVersion' => 'required|string|in:8,9',
            'hasWelcomePage' => 'boolean',
            'entities' => 'present|array',
            'entities.*.id' => 'required|string',
            // B2: Entity names must be PascalCase
            'entities.*.name' => 'required|string|min:1|regex:/^[A-Z][a-zA-Z0-9]*$/',
            'entities.*.isMultilang' => 'boolean',
            'entities.*.isMultistore' => 'boolean',
            'entities.*.hasMainImage' => 'boolean',
            'entities.*.hasImageGallery' => 'boolean',
            'entities.*.galleryHasLegend' => 'boolean',
            'entities.*.hasSortPosition' => 'boolean',
            'entities.*.exposeApi' => ['sometimes', 'boolean'],
            'entities.*.apiGet' => ['required_if:entities.*.exposeApi,true', 'boolean'],
            'entities.*.apiCreate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
            'entities.*.apiUpdate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
            'entities.*.apiDelete' => ['required_if:entities.*.exposeApi,true', 'boolean'],
            'entities.*.fields' => 'array',
            'entities.*.fields.*.id' => 'required|string',
            // B1: Field names must be valid PHP identifiers
            'entities.*.fields.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'entities.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image,repeater',
            'entities.*.fields.*.isMultilang' => 'boolean',
            'entities.*.fields.*.isRichText' => 'boolean',
            // B4: Enum values required when type is enum
            'entities.*.fields.*.enumValues' => 'nullable|required_if:entities.*.fields.*.type,enum|string',
            // Repeater fields
            'entities.*.fields.*.repeaterMode' => 'nullable|required_if:entities.*.fields.*.type,repeater|string|in:sub_entity,json',
            'entities.*.fields.*.repeaterFields' => 'nullable|required_if:entities.*.fields.*.type,repeater|array',
            'entities.*.fields.*.repeaterFields.*.id' => 'required|string',
            'entities.*.fields.*.repeaterFields.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'entities.*.fields.*.repeaterFields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean',
            'entities.*.fields.*.repeaterFields.*.isMultilang' => 'boolean',
            'entities.*.fields.*.repeaterFields.*.enumValues' => 'nullable|required_if:entities.*.fields.*.repeaterFields.*.type,enum|string',
            // Relations between entities
            // Import/Export
            'entities.*.hasImportExport' => 'boolean',
            'entities.*.importExportHasImport' => 'boolean',
            'entities.*.importExportHasExport' => 'boolean',
            'entities.*.importExportUniqueField' => 'nullable|string',
            // Front display config
            'entities.*.frontDisplay' => 'array',
            'entities.*.frontDisplay.hasHookDisplay' => 'boolean',
            'entities.*.frontDisplay.hookDisplayLayout' => 'nullable|string|in:list,grid,slider',
            'entities.*.frontDisplay.hookDisplayLimit' => 'nullable|integer|min:1|max:50',
            'entities.*.frontDisplay.hookDisplayShowImage' => 'boolean',
            'entities.*.frontDisplay.hasDedicatedPage' => 'boolean',
            'entities.*.frontDisplay.dedicatedPagePagination' => 'boolean',
            'entities.*.frontDisplay.dedicatedPageItemsPerPage' => 'nullable|integer|min:1|max:100',
            'entities.*.frontDisplay.hasWidget' => 'boolean',
            'entities.*.frontDisplay.widgetCacheTtl' => 'nullable|integer|min:0',
            'entities.*.frontDisplay.hasSeoUrls' => 'boolean',
            'entities.*.frontDisplay.seoListSlug' => 'nullable|string',
            'entities.*.relations' => 'array',
            'entities.*.relations.*.id' => 'required|string',
            'entities.*.relations.*.targetEntity' => 'required|string|min:1',
            'entities.*.relations.*.type' => 'required|string|in:many_to_one,many_to_many',
            'entities.*.relations.*.fieldName' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'entities.*.relations.*.inversedBy' => 'nullable|string',
            'adminControllers' => 'present|array',
            'adminControllers.*.id' => 'required|string',
            'adminControllers.*.name' => 'required|string|min:1',
            'adminControllers.*.linkedToEntity' => 'boolean',
            'adminControllers.*.entityId' => 'nullable|string',
            'adminControllers.*.isConfigController' => 'boolean',
            'adminControllers.*.sidebarTitle' => 'nullable|string|max:255',
            'adminControllers.*.headerTitle' => 'nullable|string|max:255',
            'adminControllers.*.configFields' => 'present|array',
            'adminControllers.*.configFields.*.id' => 'required|string',
            // B1: Config field names must be valid PHP identifiers
            'adminControllers.*.configFields.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'adminControllers.*.configFields.*.type' => 'required|string|in:string,text,html,integer,decimal,enum,boolean,image',
            'adminControllers.*.configFields.*.isMultilang' => 'boolean',
            'adminControllers.*.configFields.*.isMultistore' => 'boolean',
            // B4: Enum values required when type is enum
            'adminControllers.*.configFields.*.enumValues' => 'nullable|required_if:adminControllers.*.configFields.*.type,enum|string',
            'frontControllers' => 'present|array',
            'frontControllers.*.id' => 'required|string',
            'frontControllers.*.name' => 'required|string|min:1',
            'frontControllers.*.linkedToEntity' => 'boolean',
            'frontControllers.*.entityId' => 'nullable|string',
            'tables' => 'present|array',
            'tables.*.id' => 'required|string',
            // B8: Table names must be snake_case
            'tables.*.name' => 'required|string|min:1|regex:/^[a-z][a-z0-9_]*$/',
            'tables.*.fields' => 'array',
            'tables.*.fields.*.id' => 'required|string',
            // B1: Table field names must be valid PHP identifiers
            'tables.*.fields.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'tables.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            // B4: Enum values required when type is enum
            'tables.*.fields.*.enumValues' => 'nullable|required_if:tables.*.fields.*.type,enum|string',
            'hooks' => 'present|array',
            'hooks.*.id' => 'required|string',
            'hooks.*.name' => 'required|string|min:1',
            'hooks.*.isCustom' => 'boolean',
            'hooks.*.displayEntity' => 'boolean',
            'hooks.*.entityId' => 'nullable|string',
            'features' => 'present|array',
            'features.*.id' => 'required|string',
            'features.*.name' => 'required|string|min:1',
            'features.*.pageType' => 'required|string|in:product,order,customer,category,cart',
            'features.*.isMultistore' => 'boolean',
            'features.*.fields' => 'array',
            'features.*.fields.*.id' => 'required|string',
            // B1: Feature field names must be valid PHP identifiers
            'features.*.fields.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'features.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'features.*.fields.*.isRichText' => 'boolean',
            'features.*.fields.*.isLangField' => 'boolean',
            // B4: Enum values required when type is enum
            'features.*.fields.*.enumValues' => 'nullable|required_if:features.*.fields.*.type,enum|string',
            // AJAX endpoints
            'ajaxEndpoints' => 'array',
            'ajaxEndpoints.*.id' => 'required|string',
            'ajaxEndpoints.*.name' => 'required|string|min:1|regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',
            'ajaxEndpoints.*.context' => 'required|string|in:admin,front',
            'ajaxEndpoints.*.method' => 'required|string|in:GET,POST',
            'ajaxEndpoints.*.linkedEntity' => 'nullable|string',
            'ajaxEndpoints.*.description' => 'nullable|string',
            // Email templates
            'emailTemplates' => 'array',
            'emailTemplates.*.id' => 'required|string',
            'emailTemplates.*.name' => 'required|string|min:1|regex:/^[a-z][a-z0-9_]*$/',
            'emailTemplates.*.subject' => 'required|string|min:1',
            'emailTemplates.*.variables' => 'array',
            'emailTemplates.*.variables.*.name' => 'required|string',
            'emailTemplates.*.variables.*.description' => 'nullable|string',
            // Cron jobs
            'cronJobs' => 'array',
            'cronJobs.*.id' => 'required|string',
            'cronJobs.*.name' => 'required|string|min:1',
            'cronJobs.*.description' => 'nullable|string',
            'cronJobs.*.frequency' => 'nullable|string',
            // Console commands
            'consoleCommands' => 'array',
            'consoleCommands.*.id' => 'required|string',
            'consoleCommands.*.name' => 'required|string|min:1|regex:/^[a-z][a-z0-9-]*$/',
            'consoleCommands.*.description' => 'nullable|string',
            'consoleCommands.*.arguments' => 'array',
            'consoleCommands.*.arguments.*.name' => 'required|string',
            'consoleCommands.*.arguments.*.description' => 'nullable|string',
            'consoleCommands.*.arguments.*.required' => 'boolean',
            // Dashboard widgets
            'dashboardWidgets' => 'array',
            'dashboardWidgets.*.id' => 'required|string',
            'dashboardWidgets.*.name' => 'required|string|min:1',
            'dashboardWidgets.*.type' => 'required|string|in:counter,recent_list,chart',
            'dashboardWidgets.*.linkedEntity' => 'nullable|string',
        ];
    }

    public function getModuleName(): string
    {
        return $this->moduleName;
    }

    public function getAuthorName(): string
    {
        return $this->authorName;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getModulePath(): string
    {
        return $this->modulePath;
    }

    public function getStubPath(): string
    {
        return $this->stubPath;
    }

    public function hasAdminController(): bool
    {
        $controllers = $this->data['adminControllers'] ?? [];

        return is_array($controllers) && ! empty($controllers);
    }

    public function getAdminControllers(): array
    {
        return $this->data['adminControllers'] ?? [];
    }

    public function hasDatabase(): bool
    {
        return ! empty($this->data['tables']) || ! empty($this->data['entities']) || $this->hasProductFeatures();
    }

    public function hasProductFeatures(): bool
    {
        return $this->hasFeaturesForPage('product');
    }

    public function hasOrderFeatures(): bool
    {
        return $this->hasFeaturesForPage('order');
    }

    public function hasCustomerFeatures(): bool
    {
        return $this->hasFeaturesForPage('customer');
    }

    public function hasCategoryFeatures(): bool
    {
        return $this->hasFeaturesForPage('category');
    }

    public function hasCartFeatures(): bool
    {
        return $this->hasFeaturesForPage('cart');
    }

    public function hasFeaturesForPage(string $pageType): bool
    {
        foreach ($this->getFeatures() as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === $pageType) {
                return true;
            }
        }

        return false;
    }

    public function getFeaturesForPage(string $pageType): array
    {
        return array_filter($this->getFeatures(), fn ($f) => ($f['pageType'] ?? '') === $pageType);
    }

    public function getFrontControllers(): array
    {
        return $this->data['frontControllers'] ?? [];
    }

    public function hasFrontControllers(): bool
    {
        $controllers = $this->data['frontControllers'] ?? [];

        return is_array($controllers) && ! empty($controllers);
    }

    public function hasAdminServices(): bool
    {
        return ! empty($this->data['adminServices']);
    }

    public function getEntityById($entityId): array
    {
        $entities = $this->getEntities();

        return collect($entities)->firstWhere('id', $entityId) ?? [];
    }

    public function getEntityByName(string $name): ?array
    {
        $entities = $this->getEntities();

        return collect($entities)->firstWhere('name', $name);
    }

    public function getEntities(): array
    {
        return $this->data['entities'] ?? [];
    }

    public function getHooks(): array
    {
        return $this->data['hooks'] ?? [];
    }

    public function getTables(): array
    {
        return $this->data['tables'] ?? [];
    }

    public function getFeatures(): array
    {
        return $this->data['features'] ?? [];
    }

    public function hasHooks(): bool
    {
        return ! empty($this->getHooks());
    }

    public function hasFeatures(): bool
    {
        return ! empty($this->getFeatures());
    }

    public function getEntityRelations(array $entity): array
    {
        return $entity['relations'] ?? [];
    }

    public function hasEntityRelations(array $entity): bool
    {
        return ! empty($entity['relations']);
    }

    public function hasRepeaterFields(): bool
    {
        foreach ($this->getEntities() as $entity) {
            foreach ($entity['fields'] ?? [] as $field) {
                if ($field['type'] === 'repeater') {
                    return true;
                }
            }
        }

        return false;
    }

    public function getEntityRepeaterFields(array $entity): array
    {
        return array_filter($entity['fields'] ?? [], fn ($field) => $field['type'] === 'repeater');
    }

    public function hasApiEntities(): bool
    {
        if ($this->version !== '9') {
            return false;
        }

        foreach ($this->getEntities() as $entity) {
            if (! empty($entity['exposeApi'])) {
                return true;
            }
        }

        return false;
    }

    public function getHasWelcomePage(): bool
    {
        return (bool) ($this->data['hasWelcomePage'] ?? true);
    }

    public function getDisplayName(): string
    {
        return $this->data['displayName'] ?? Str::ucfirst($this->getModuleName());
    }

    public function getDescription(): string
    {
        return $this->data['description'] ?? 'Description du module '.$this->getModuleName();
    }

    public function toArray(): array
    {
        return [
            'moduleName' => Str::lower($this->getModuleName()),
            'ModuleName' => Str::ucfirst($this->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->getModuleName()),
            'moduleNameSnakeCase' => Str::snake($this->getModuleName()),
            'authorName' => Str::lower($this->getAuthorName()),
            'AuthorName' => Str::ucfirst($this->getAuthorName()),
            'authorNameCamelCase' => Str::camel($this->getAuthorName()),
            'displayName' => $this->data['displayName'] ?? Str::ucfirst($this->getModuleName()),
            'description' => $this->data['description'] ?? 'Description du module '.$this->getModuleName(),
        ];
    }

    public function getData(): array
    {
        return $this->data;
    }
}
