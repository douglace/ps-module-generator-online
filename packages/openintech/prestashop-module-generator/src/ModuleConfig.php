<?php

namespace OpenInTech\PrestashopModuleGenerator;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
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
        $this->moduleName = $data['moduleName'];
        $this->authorName = $data['authorName'] ?? config('prestashop-generator.default_author', 'Dilios');
        $this->version = $data['version'] ?? config('prestashop-generator.default_version', '1.7.7.8_9');

        $outputPath = $config['output_path'] ?? config('prestashop-generator.output_path', storage_path('prestashop-modules'));
        $this->modulePath = $outputPath . '/' . $this->moduleName;

        $stubsPath = $config['stubs_path'] ?? config('prestashop-generator.stubs_path');
        if ($stubsPath === null) {
            $stubsPath = dirname(__DIR__) . '/stubs';
        }
        $this->stubPath = rtrim($stubsPath, '/') . '/' . $this->version . '/';
    }

    public static function fromArray(array $data, array $config = []): self
    {
        return new self($data, $config);
    }

    public static function fromJsonFile(string $path, array $config = []): self
    {
        if (!file_exists($path)) {
            throw new InvalidConfigException("Config file not found: {$path}");
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidConfigException("Invalid JSON in config file: " . json_last_error_msg());
        }

        return new self($data, $config);
    }

    public function validate(): void
    {
        $validator = Validator::make($this->data, static::validationRules());

        if ($validator->fails()) {
            throw new InvalidConfigException(
                "Invalid module configuration: " . implode(', ', $validator->errors()->all())
            );
        }
    }

    public static function validationRules(): array
    {
        return [
            'moduleName' => 'required|string|min:3|regex:/^[a-zA-Z0-9_]+$/',
            'authorName' => 'required|string|min:1',
            'entities' => 'present|array',
            'entities.*.id' => 'required|string',
            'entities.*.name' => 'required|string|min:1',
            'entities.*.isMultilang' => 'boolean',
            'entities.*.isMultistore' => 'boolean',
            'entities.*.hasMainImage' => 'boolean',
            'entities.*.hasSortPosition' => 'boolean',
            'entities.*.fields' => 'array',
            'entities.*.fields.*.id' => 'required|string',
            'entities.*.fields.*.name' => 'required|string|min:1',
            'entities.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'entities.*.fields.*.isMultilang' => 'boolean',
            'entities.*.fields.*.isRichText' => 'boolean',
            'entities.*.fields.*.enumValues' => 'nullable|string',
            'adminControllers' => 'present|array',
            'adminControllers.*.id' => 'required|string',
            'adminControllers.*.name' => 'required|string|min:1',
            'adminControllers.*.linkedToEntity' => 'boolean',
            'adminControllers.*.entityId' => 'nullable|string',
            'adminControllers.*.isConfigController' => 'boolean',
            'adminControllers.*.configFields' => 'present|array',
            'adminControllers.*.configFields.*.id' => 'required|string',
            'adminControllers.*.configFields.*.name' => 'required|string|min:1',
            'adminControllers.*.configFields.*.type' => 'required|string|in:string,text,html,integer,decimal,enum,boolean,image',
            'adminControllers.*.configFields.*.isMultilang' => 'boolean',
            'adminControllers.*.configFields.*.isMultistore' => 'boolean',
            'adminControllers.*.configFields.*.enumValues' => 'nullable|string',
            'frontControllers' => 'present|array',
            'frontControllers.*.id' => 'required|string',
            'frontControllers.*.name' => 'required|string|min:1',
            'frontControllers.*.linkedToEntity' => 'boolean',
            'frontControllers.*.entityId' => 'nullable|string',
            'tables' => 'present|array',
            'tables.*.id' => 'required|string',
            'tables.*.name' => 'required|string|min:1',
            'tables.*.fields' => 'array',
            'tables.*.fields.*.id' => 'required|string',
            'tables.*.fields.*.name' => 'required|string|min:1',
            'tables.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'tables.*.fields.*.enumValues' => 'nullable|string',
            'hooks' => 'present|array',
            'hooks.*.id' => 'required|string',
            'hooks.*.name' => 'required|string|min:1',
            'hooks.*.isCustom' => 'boolean',
            'hooks.*.displayEntity' => 'boolean',
            'hooks.*.entityId' => 'nullable|string',
            'features' => 'present|array',
            'features.*.id' => 'required|string',
            'features.*.name' => 'required|string|min:1',
            'features.*.pageType' => 'required|string|in:product,category,brand,supplier',
            'features.*.isMultistore' => 'boolean',
            'features.*.fields' => 'array',
            'features.*.fields.*.id' => 'required|string',
            'features.*.fields.*.name' => 'required|string|min:1',
            'features.*.fields.*.type' => 'required|string|in:date,integer,decimal,string,text,html,enum,boolean,image',
            'features.*.fields.*.isRichText' => 'boolean',
            'features.*.fields.*.isLangField' => 'boolean',
            'features.*.fields.*.enumValues' => 'nullable|string',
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
        return is_array($controllers) && !empty($controllers);
    }

    public function getAdminControllers(): array
    {
        return $this->data['adminControllers'] ?? [];
    }

    public function hasDatabase(): bool
    {
        return !empty($this->data['tables']) || !empty($this->data['entities']);
    }

    public function getFrontControllers(): array
    {
        return $this->data['frontControllers'] ?? [];
    }

    public function hasFrontControllers(): bool
    {
        $controllers = $this->data['frontControllers'] ?? [];
        return is_array($controllers) && !empty($controllers);
    }

    public function hasAdminServices(): bool
    {
        return !empty($this->data['adminServices']);
    }

    public function getEntityById($entityId): array
    {
        $entities = $this->getEntities();
        return collect($entities)->firstWhere('id', $entityId) ?? [];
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
        return !empty($this->getHooks());
    }

    public function hasFeatures(): bool
    {
        return !empty($this->getFeatures());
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
        ];
    }

    public function getData(): array
    {
        return $this->data;
    }
}
