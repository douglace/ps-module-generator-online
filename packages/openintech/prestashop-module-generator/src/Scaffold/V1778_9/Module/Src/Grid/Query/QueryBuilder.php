<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Query;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class QueryBuilder implements ModuleSubInterface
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
            $stubs[] = $this->getQueryBuilderStub($entity);
        }

        return $stubs;
    }

    public function getQueryBuilderStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'QueryBuilder');
        $stub->setExt('php');
        $stub->setReplaces($this->getQueryBuilderReplaces($entity));
        $stub->setConditions($this->getQueryBuilderConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Grid/Query/QueryBuilder.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Grid/Query';
    }

    private function getQueryBuilderReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::snake($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'filters' => $this->generateFilters($entity)
        ];
    }

    private function getQueryBuilderConditions(array $entity): array
    {
        return [
            'hasMultilang' => $this->hasMultilangFields($entity),
            'hasLang' => $this->hasMultilangFields($entity)
        ];
    }

    private function generateFilters(array $entity): string
    {
        $filters = [];

        foreach ($entity['fields'] as $field) {
            // Ignorer les champs déjà gérés ou système
            if (in_array($field['name'], ['id', 'position', 'active'])) {
                continue;
            }

            $filterCode = $this->generateFilterCode($field, $entity);

            if ($filterCode) {
                $filters[] = $filterCode;
            }
        }

        if (isset($entity['hasSortPosition']) && $entity['hasSortPosition']) {
            $filters[] = $this->generateFilterCode(['name' => 'position', 'type' => 'integer'], $entity);
        }

        return implode("\n\n            ", $filters);
    }

    private function generateFilterCode(array $field, array $entity): string
    {
        $fieldName = $field['name'];
        $entityName = Str::camel($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());

        // Déterminer si c'est un champ multilingue
        $isMultilang = $field['isMultilang'] ?? false;

        if ($isMultilang) {
            // Champ multilingue - recherche dans la table _lang
            switch ($field['type']) {
                case 'string':
                case 'text':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}_lang.`{$fieldName}` LIKE :{$fieldName}');
                \$qb->setParameter('{$fieldName}', '%' . \$filter . '%');
                continue;
            }";

                case 'integer':
                case 'decimal':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}_lang.`{$fieldName}` = :{$fieldName}');
                \$qb->setParameter('{$fieldName}', \$filter);
                continue;
            }";

                default:
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}_lang.`{$fieldName}` LIKE :{$fieldName}');
                \$qb->setParameter('{$fieldName}', '%' . \$filter . '%');
                continue;
            }";
            }
        } else {
            // Champ normal - recherche dans la table principale
            switch ($field['type']) {
                case 'string':
                case 'text':
                case 'enum':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}.`{$fieldName}` LIKE :{$fieldName}');
                \$qb->setParameter('{$fieldName}', '%' . \$filter . '%');
                continue;
            }";

                case 'integer':
                case 'decimal':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}.`{$fieldName}` = :{$fieldName}');
                \$qb->setParameter('{$fieldName}', \$filter);
                continue;
            }";

                case 'date':
                case 'datetime':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}.`{$fieldName}` LIKE :{$fieldName}');
                \$qb->setParameter('{$fieldName}', \$filter . '%');
                continue;
            }";

                case 'boolean':
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}.`{$fieldName}` = :{$fieldName}');
                \$qb->setParameter('{$fieldName}', (int) \$filter);
                continue;
            }";

                default:
                    return "if ('{$fieldName}' === \$filterName) {
                \$qb->andWhere('{$moduleName}_{$entityName}.`{$fieldName}` LIKE :{$fieldName}');
                \$qb->setParameter('{$fieldName}', '%' . \$filter . '%');
                continue;
            }";
            }
        }
    }

    private function hasMultilangFields(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['isMultilang'] ?? false) {
                return true;
            }
        }
        return false;
    }
}
