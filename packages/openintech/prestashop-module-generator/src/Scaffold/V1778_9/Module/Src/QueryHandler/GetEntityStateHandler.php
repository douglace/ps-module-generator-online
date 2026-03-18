<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\QueryHandler;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class GetEntityStateHandler implements ModuleSubInterface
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
            // Générer seulement pour les entités qui ont un champ 'active'
            if ($this->hasActiveField($entity)) {
                $stubs[] = $this->getGetEntityStateHandlerStub($entity);
                $stubs[] = $this->getGetEntityStateHandlerInterfaceStub($entity);
            }
        }

        return $stubs;
    }

    public function getGetEntityStateHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getHandlerStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('Get' . Str::ucfirst($entity['name']) . 'StateHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getGetEntityStateHandlerReplaces($entity));
        $stub->setConditions($this->getGetEntityStateHandlerConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getGetEntityStateHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getHandlerInterfaceStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('Get' . Str::ucfirst($entity['name']) . 'StateHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getGetEntityStateHandlerReplaces($entity));
        $stub->setConditions($this->getGetEntityStateHandlerConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getHandlerStubPath(): string
    {
        return $this->config->getStubPath() . 'src/QueryHandler/GetEntityStateHandler.stub';
    }

    private function getHandlerInterfaceStubPath(): string
    {
        return $this->config->getStubPath() . 'src/QueryHandler/GetEntityStateHandlerInterface.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/QueryHandler';
    }

    private function getGetEntityStateHandlerReplaces(array $entity): array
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

    private function getGetEntityStateHandlerConditions(array $entity): array
    {
        return [
            'hasActive' => $this->hasActiveField($entity)
        ];
    }

    private function hasActiveField(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'active' && $field['type'] === 'boolean') {
                return true;
            }
        }
        return false;
    }
}
