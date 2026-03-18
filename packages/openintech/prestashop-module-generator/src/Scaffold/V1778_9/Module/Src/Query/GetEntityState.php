<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Query;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class GetEntityState implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->config->getEntities();

        if (empty($entities)) {
            return $stubs;
        }

        foreach ($entities as $entity) {
            $stubs[] = $this->getGetEntityStateStub($entity);
        }

        return $stubs;
    }

    public function getGetEntityStateStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('Get' . Str::ucfirst($entity['name']) . 'State');
        $stub->setExt('php');
        $stub->setReplaces($this->getGetEntityStateReplaces($entity));
        $stub->setConditions($this->getGetEntityStateConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Query/GetEntityState.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Query';
    }

    private function getGetEntityStateReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName
        ];
    }

    private function getGetEntityStateConditions(array $entity): array
    {
        // Pas de conditions spéciales pour les Query GetEntityState
        return [];
    }
}
