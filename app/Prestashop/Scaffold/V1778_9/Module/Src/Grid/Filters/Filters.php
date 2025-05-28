<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Grid\Filters;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Filters implements ModuleSubInterface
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
            $stubs[] = $this->getFiltersStub($entity);
        }

        return $stubs;
    }

    public function getFiltersStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'Filters');
        $stub->setExt('php');
        $stub->setReplaces($this->getFiltersReplaces($entity));
        $stub->setConditions($this->getFiltersConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Grid/Filters/Filters.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Grid/Filters';
    }

    private function getFiltersReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $moduleName = Str::snake($this->query->getModuleName());
        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'moduleName' => $moduleName
        ];
    }

    private function getFiltersConditions(array $entity): array
    {
        // Pas de conditions spéciales pour les Filters
        return [];
    }
}
