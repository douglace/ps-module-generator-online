<?php

namespace App\Prestashop\Query;

use App\Http\Requests\PrestashopModuleRequest;
use Illuminate\Support\Str;

class Query
{
    private $moduleName;
    private $authorName;
    private $version = '1.7.7.8_9';

    public function fromRequest(PrestashopModuleRequest $request)
    {
        $this->moduleName = $request->input('moduleName');
        $this->authorName = $request->input('authorName', 'Dilios');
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
}
