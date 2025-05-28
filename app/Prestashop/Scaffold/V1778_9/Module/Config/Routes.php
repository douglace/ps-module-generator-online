<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Routes implements ModuleSubInterface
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
        $stub->setTo($this->getModulePath() . '/routes');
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
            $entityNamePlural = Str::plural($entityName);
            $entityNameSingular = Str::singular($entityNamePlural);
            $entityNameCamelCase = Str::camel($entityName);
            $entityNameSnakeCase = Str::snake($entityName);
            $EntityName = Str::ucfirst($entity['name']);
            $controllerName = Str::ucfirst($controller['name']);
            $AuthorName = Str::ucfirst($this->query->getAuthorName());

            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                    'entityNamePlural' => $entityNamePlural,
                    'entityNameSingular' => $entityNameSingular,
                    'entityNameCamelCase' => $entityNameCamelCase,
                    'entity_name' => $entityNameSnakeCase,
                    'ControllerName' => $controllerName,
                    'AuthorName' => $AuthorName,
                ],
                [
                    'hasIndexAction' => true,
                    'hasSearchAction' => true,
                    'hasCreateAction' => true,
                    'hasEditAction' => true,
                    'hasDeleteAction' => true,
                    'hasDeleteImageAction' => true,
                    'hasDeleteBulkAction' => true,
                    'hasToggleAction' => true,
                    'hasBulkStatusDisableAction' => true,
                    'hasBulkStatusEnableAction' => true,
                    'hasBulkPositionAction' => true,
                    'hasExportAction' => true
                ],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/routes.stub';
    }

    public function getEntityStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/routes/entity.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/config';
    }

    public function getName(): string
    {
        return 'routes';
    }

    public function getEntityName(): string
    {
        return 'entity';
    }

    public function getReplaces(): array
    {
        return [
            "routes" => $this->buildEntities(),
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

        $entities = "";
        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->query->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $entityName = Str::lower($entity['name']);
            $moduleName = Str::lower($this->query->getModuleName());

            // Ajouter un saut de ligne si ce n'est pas le premier route
            if (!empty($entities)) {
                $entities .= "\n";
            }

            $entities .= "$entityName:\n";
            $entities .= "  resource: \"routes/$entityName.yml\"\n";
            $entities .= "  prefix: \"/$moduleName/$entityName\"";
        }

        return $entities;
    }
}
