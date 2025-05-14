<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Query\Query;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class AdminServices implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('yml');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getEntityStub(
        string $entityName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub();
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($entityName);
        $stub->setExt('yml');
        $stub->setReplaces($replaces);
        $stub->setConditions($conditions);
        $stub->setCanGenerate($canGenerate);
        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [
            $this->getStub(),
        ];


        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->query->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $moduleName = Str::lower($this->query->getModuleName());
            $ModuleName = Str::ucfirst($this->query->getModuleName());
            $entityName = Str::lower($entity['name']);
            $EntityName = Str::ucfirst($entity['name']);

            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                ],
                [
                    'hasImage' => false,
                    'hasPosition' => false,
                    'canActive' => false,
                ],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/admin/services.stub';
    }

    public function getEntityStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/admin/entity.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/config/admin';
    }

    public function getName(): string
    {
        return 'services';
    }

    public function getEntityName(): string
    {
        return 'entity';
    }

    public function getReplaces(): array
    {
        return [
            "entities" => $this->buildEntities(),
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return true;
    }

    private function buildEntities(): string
    {
        if (!$this->query->hasAdminController()) {
            return "";
        }

        $entities = <<<EOT
        EOT;

        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            $entity = $this->query->getEntityById($controller['entityId']);
            $entityName = Str::lower($entity['name']);

            $entities .= <<<EOT
            - { resource: ./$entityName.yml}
            EOT;
        }

        return $entities;
    }
}
