<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\ApiPlatform;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class ApiResource implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        if (! $this->config->hasApiEntities()) {
            return $stubs;
        }

        foreach ($this->config->getEntities() as $entity) {
            if (empty($entity['exposeApi'])) {
                continue;
            }
            $stubs[] = $this->getApiResourceStub($entity);
            if (! empty($entity['apiGet'])) {
                $stubs[] = $this->getGetForEditingStub($entity);
                $stubs[] = $this->getGetForEditingHandlerStub($entity);
            }
        }

        return $stubs;
    }

    private function getApiResourceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/ApiPlatform/ApiResource.stub');
        $stub->setTo($this->config->getModulePath().'/src/ApiPlatform/Resources');
        $stub->setName(Str::ucfirst($entity['name']));
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([
            'apiGet' => ! empty($entity['apiGet']),
            'apiCreate' => ! empty($entity['apiCreate']),
            'apiUpdate' => ! empty($entity['apiUpdate']),
            'apiDelete' => ! empty($entity['apiDelete']),
        ]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getGetForEditingStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/Query/GetEntityForEditing.stub');
        $stub->setTo($this->config->getModulePath().'/src/Query');
        $stub->setName('Get'.Str::ucfirst($entity['name']).'ForEditing');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getGetForEditingHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/QueryHandler/GetEntityForEditingHandler.stub');
        $stub->setTo($this->config->getModulePath().'/src/QueryHandler');
        $stub->setName('Get'.Str::ucfirst($entity['name']).'ForEditingHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getReplaces(array $entity): array
    {
        return [
            'AuthorName' => Str::ucfirst($this->config->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->config->getModuleName()),
            'moduleName' => Str::lower($this->config->getModuleName()),
            'EntityName' => Str::ucfirst($entity['name']),
            'entityName' => Str::camel($entity['name']),
            'entity_name' => Str::snake($entity['name']),
        ];
    }
}
