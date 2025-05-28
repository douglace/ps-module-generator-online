<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Data\Factory;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class GridDataFactory implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->query->getEntities();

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
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Grid/Data/Factory/GridDataFactory.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Grid/Data/Factory';
    }

    private function getGridDataFactoryReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $moduleName = Str::snake($this->query->getModuleName());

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
            if (
                in_array($field['type'], ['image', 'file']) ||
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture') ||
                str_contains(strtolower($field['name']), 'logo') ||
                str_contains(strtolower($field['name']), 'cover')
            ) {
                return true;
            }
        }
        return true;
    }
}
