<?php

namespace App\Prestashop\Query;

use App\Http\Requests\PrestashopModuleRequest;
use Illuminate\Support\Str;

class Query
{
    private $moduleName;
    private $authorName;
    private $version = '1.7.7.8_9';
    private $request;
    public function fromRequest(PrestashopModuleRequest $request)
    {
        $this->moduleName = $request->input('moduleName');
        $this->authorName = $request->input('authorName', 'Dilios');
        $this->request = $request;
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
        return storage_path() . '/modules/' . $this->moduleName;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->getVersion() . '/';
    }

    public function getRequest(): PrestashopModuleRequest
    {
        return $this->request;
    }

    public function hasAdminController(): bool
    {
        return $this->request->has('adminControllers')
            && is_array($this->request->input('adminControllers'))
            && !empty($this->request->input('adminControllers'));
    }

    public function getAdminControllers(): array
    {
        return $this->request->input('adminControllers', []);
    }

    public function hasDatabase(): bool
    {
        return $this->request->has('tables') || $this->request->has('entities');
    }

    public function getFrontControllers(): array
    {
        return $this->request->input('frontControllers', []);
    }

    public function hasFrontControllers(): bool
    {
        return $this->request->has('frontControllers')
            && is_array($this->request->input('frontControllers'))
            && !empty($this->request->input('frontControllers'));
    }

    public function hasAdminServices(): bool
    {
        return $this->request->has('adminServices');
    }

    public function getEntityById($entityId): array
    {
        $entities = $this->getEntities();
        $entity = collect($entities)->firstWhere('id', $entityId);
        return $entity;
    }

    public function getEntities(): array
    {
        return $this->request->input('entities', []);
    }

    public function getHooks()
    {
        return $this->request->input('hooks', []);
    }

    public function getTables(): array
    {
        return $this->request->input('tables', []);
    }

    public function getFeatures(): array
    {
        return $this->request->input('features', []);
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

    public function hasHooks(): bool
    {
        return !empty($this->getHooks());
    }

    public function hasFeatures(): bool
    {
        return !empty($this->getFeatures());
    }
}
