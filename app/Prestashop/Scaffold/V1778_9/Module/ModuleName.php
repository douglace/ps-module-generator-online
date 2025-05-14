<?php

namespace App\Prestashop\Scaffold\V1778_9\Module;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class ModuleName implements ModuleSubInterface
{
    use ModuleTrait;


    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getStubs(): array
    {
        return [
            $this->getStub(),
        ];
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/modulename.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName();
    }

    public function getName(): string
    {
        return $this->query->getModuleName();
    }

    public function getReplaces(): array
    {
        return [
            'moduleName' => Str::lower($this->query->getModuleName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->query->getModuleName()),
            'moduleNameSnakeCase' => Str::snake($this->query->getModuleName()),
            'authorName' => Str::lower($this->query->getAuthorName()),
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'authorNameCamelCase' => Str::camel($this->query->getAuthorName()),
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return true;
    }
}
