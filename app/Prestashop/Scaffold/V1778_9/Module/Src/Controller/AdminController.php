<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Controller;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class AdminController implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $adminControllers = $this->query->getAdminControllers();

        if (empty($adminControllers)) {
            return $stubs;
        }

        foreach ($adminControllers as $controller) {
            $stubs[] = $this->getAdminControllerStub($controller);
        }

        return $stubs;
    }

    public function getAdminControllerStub(array $controller): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getControllerName($controller));
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($controller));
        $stub->setConditions($this->getConditions($controller));
        $stub->setCanGenerate(true);

        return $stub;
    }

    protected function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Controller/AdminControllerName.stub';
    }

    protected function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Controller';
    }

    protected function getControllerName(array $controller): string
    {
        return Str::ucfirst($controller['name']);
    }

    protected function getReplaces(array $controller): array
    {
        $authorName = Str::ucfirst($this->query->getAuthorName());
        $moduleName = Str::ucfirst($this->query->getModuleName());
        $ControllerName = $this->getControllerName($controller);
        $entityName = '';
        $entityNameLower = '';
        $entityNamePlural = '';
        $entityNameSnakeCase = '';
        $exportFields = '';
        $exportFieldsContent = '';

        // Si le controller est lié à une entité, récupérer les infos de cette entité
        if (!empty($controller['linkedToEntity']) && !empty($controller['entityId'])) {
            $entity = $this->query->getEntityById($controller['entityId']);

            if (!empty($entity)) {
                $entityName = Str::ucfirst($entity['name']);
                $entityNameLower = Str::camel($entity['name']);
                $entityNamePlural = Str::plural($entityNameLower);
                $entityNameSnakeCase = Str::snake($entity['name']);

                // Génération des champs d'export
                $exportFields = $this->generateExportFields($entity);
                $exportFieldsContent = $this->generateExportFieldsContent($entity);
            }
        }

        $moduleNameLower = Str::camel($this->query->getModuleName());

        return [
            'authorName' => Str::lower($this->query->getAuthorName()),
            'AuthorName' => $authorName,
            'moduleName' => Str::lower($moduleName),
            'ControllerName' => $ControllerName,
            'ModuleName' => $moduleName,
            'moduleNameLower' => $moduleNameLower,
            'EntityName' => $entityName,
            'entityName' => $entityNameLower,
            'entityNameLower' => $entityNameLower,
            'entityNamePlural' => $entityNamePlural,
            'entityNameSnakeCase' => $entityNameSnakeCase,
            'exportFields' => $exportFields,
            'exportFieldsContent' => $exportFieldsContent
        ];
    }

    protected function getConditions(array $controller): array
    {
        $conditions = [
            'isEntity' => !empty($controller['linkedToEntity']),
            'isNotEntity' => empty($controller['linkedToEntity']),
            'hasImage' => true, // Toujours vrai selon les exigences
        ];

        // Si le controller est lié à une entité, vérifier les propriétés spéciales
        if (!empty($controller['linkedToEntity']) && !empty($controller['entityId'])) {
            $entity = $this->query->getEntityById($controller['entityId']);

            if (!empty($entity)) {
                $conditions['hasActive'] = $this->hasFieldNamed($entity, 'active');
                $conditions['hasPosition'] = $this->hasFieldNamed($entity, 'position');
                $conditions['hasLang'] = !empty($entity['isMultilang']);
            }
        }

        return $conditions;
    }

    protected function hasFieldNamed(array $entity, string $fieldName): bool
    {
        if (empty($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if ($field['name'] === $fieldName) {
                return true;
            }
        }

        return false;
    }

    protected function generateExportFields(array $entity): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $fields = [];

        foreach ($entity['fields'] as $field) {
            $fieldName = $field['name'];
            $fieldLabel = Str::ucfirst($field['name']);

            $fields[] = "'{$fieldName}' => \$this->trans('{$fieldLabel}', 'Admin.Global'),";
        }

        return implode("\n            ", $fields);
    }

    protected function generateExportFieldsContent(array $entity): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $fields = [];

        foreach ($entity['fields'] as $field) {
            $fieldName = $field['name'];
            $snakeCase = Str::snake($fieldName);

            $fields[] = "'{$fieldName}' => \$record['{$snakeCase}'],";
        }

        return implode("\n                ", $fields);
    }
}
