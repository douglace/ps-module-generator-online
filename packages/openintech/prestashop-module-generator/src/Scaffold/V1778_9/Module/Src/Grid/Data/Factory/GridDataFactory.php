<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Data\Factory;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class GridDataFactory implements ModuleSubInterface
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
            $stubs[] = $this->getGridDataFactoryStub($entity);
        }

        return $stubs;
    }

    public function getGridDataFactoryStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'GridDataFactory');
        $stub->setExt('php');
        $stub->setReplaces($this->getGridDataFactoryReplaces($entity));
        $stub->setConditions($this->getGridDataFactoryConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Grid/Data/Factory/GridDataFactory.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Grid/Data/Factory';
    }

    private function getGridDataFactoryReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());

        return [
            'moduleName' => $moduleName,
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName
        ];
    }

    private function getGridDataFactoryConditions(array $entity): array
    {
        return [
            'hasImage' => $this->hasImageFields($entity)
        ];
    }

    private function hasImageFields(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'image') {
                return true;
            }
        }

        return isset($entity['hasMainImage']) && $entity['hasMainImage'];
    }
}
