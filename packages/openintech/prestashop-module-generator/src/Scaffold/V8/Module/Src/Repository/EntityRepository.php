<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Src\Repository;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class EntityRepository implements ModuleSubInterface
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
            $stubs[] = $this->getEntityRepositoryStub($entity);
        }

        return $stubs;
    }

    public function getEntityRepositoryStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'Repository');
        $stub->setExt('php');
        $stub->setReplaces($this->getEntityRepositoryReplaces($entity));
        $stub->setConditions($this->getEntityRepositoryConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Repository/EntityRepository.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Repository';
    }

    private function getEntityRepositoryReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $entity_name = Str::snake($entity['name']);
        $moduleName = Str::lower($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'entity_name' => $entity_name,
            'moduleName' => $moduleName,
            'selectFields' => $this->generateSelectFields($entity),
            'selectFieldsLang' => $this->generateSelectFieldsLang($entity),
            'findByMethods' => $this->generateFindByMethods($entity),
            'customMethods' => $this->generateCustomMethods($entity),
            'searchMethods' => $this->generateSearchMethods($entity),
            'aggregateMethods' => $this->generateAggregateMethods($entity),
            'relationMethods' => $this->generateRelationMethods($entity)
        ];
    }

    private function getEntityRepositoryConditions(array $entity): array
    {
        return [
            'hasMultilang' => $this->hasMultilangFields($entity),
            'hasActive' => $this->hasActiveField($entity),
            'hasPosition' => $this->hasPositionField($entity),
            'hasImage' => $this->hasImageFields($entity),
            'hasDate' => $this->hasDateFields($entity),
            'hasRelations' => $this->hasRelationFields($entity),
            'hasSearch' => $this->hasSearchableFields($entity)
        ];
    }

    private function generateSelectFields(array $entity): string
    {
        $moduleName = Str::snake($this->config->getModuleName());
        $fields = ["oa.id_{$moduleName}_{$entity['name']}"];

        foreach ($entity['fields'] as $field) {
            // Skip repeater sub_entity fields (they are relations, not columns)
            if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                continue;
            }
            if (!($field['isMultilang'] ?? false) && $field['name'] !== 'id') {
                $fields[] = "oa.{$field['name']}";
            }
        }

        return implode(', ', $fields);
    }

    private function generateSelectFieldsLang(array $entity): string
    {
        $fields = [];

        foreach ($entity['fields'] as $field) {
            if ($field['type'] === 'repeater') {
                continue;
            }
            if ($field['isMultilang'] ?? false) {
                $fields[] = "dcl.{$field['name']}";
            }
        }

        return empty($fields) ? '' : ', ' . implode(', ', $fields);
    }

    private function generateFindByMethods(array $entity): string
    {
        $methods = [];
        $entityName = Str::ucfirst($entity['name']);
        $entity_name = Str::snake($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());

        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'id' || ($field['isMultilang'] ?? false) || $field['type'] === 'repeater') {
                continue;
            }

            $fieldName = Str::ucfirst($field['name']);
            $fieldNameCamel = Str::camel($field['name']);
            $phpType = $this->getPhpType($field['type']);

            $methods[] = "
    /**
     * Find {$entityName} by {$field['name']}
     *
     * @param {$phpType} \${$fieldNameCamel}
     * @return array
     */
    public function findBy{$fieldName}({$phpType} \${$fieldNameCamel}): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . '{$moduleName}_{$entity_name}', 'oa')
            ->select('{$this->generateSelectFields($entity)}{$this->generateSelectFieldsLang($entity)}')
            ->andWhere('oa.{$field['name']} = :{$fieldNameCamel}')
            ->setParameter('{$fieldNameCamel}', \${$fieldNameCamel});
            
        " . ($this->hasMultilangFields($entity) ? "
        \$qb->leftJoin(
            'oa',
            _DB_PREFIX_ . '{$moduleName}_{$entity_name}_lang',
            'dcl',
            'dcl.id_{$moduleName}_{$entity_name} = oa.id_{$moduleName}_{$entity_name}AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \\Context::getContext()->language->id);" : "") . "
        
        return \$qb->execute()->fetchAllAssociative();
    }";
        }

        return implode("\n", $methods);
    }

    private function generateCustomMethods(array $entity): string
    {
        $methods = [];
        $entityName = Str::ucfirst($entity['name']);
        $entity_name = Str::snake($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());

        // Méthode pour récupérer les actifs
        if ($this->hasActiveField($entity)) {
            $methods[] = "
    /**
     * Get active {$entityName}s
     *
     * @param int \$id_lang
     * @param int \$limit
     * @return array
     */
    public function getActive{$entityName}s(int \$id_lang, int \$limit = 10): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . '{$moduleName}_{$entity_name}', 'oa')
            ->select('{$this->generateSelectFields($entity)}{$this->generateSelectFieldsLang($entity)}')
            ->andWhere('oa.active = 1')
            ->setMaxResults(\$limit);
            
        " . ($this->hasMultilangFields($entity) ? "
        \$qb->leftJoin(
            'oa',
            _DB_PREFIX_ . '{$moduleName}_{$entity_name}_lang',
            'dcl',
            'dcl.id_{$moduleName}_{$entity_name} = oa.id_{$moduleName}_{$entity_name} AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \$id_lang);" : "") . "
        
        " . ($this->hasPositionField($entity) ? "\$qb->orderBy('oa.position', 'ASC');" : "\$qb->orderBy('oa.id_{$moduleName}_{$entity_name}', 'DESC');") . "
        
        return \$qb->execute()->fetchAllAssociative();
    }";
        }

        // Méthode pour récupérer par position
        if ($this->hasPositionField($entity)) {
            $methods[] = "
    /**
     * Get {$entityName}s ordered by position
     *
     * @param int \$id_lang
     * @param int \$limit
     * @return array
     */
    public function get{$entityName}sByPosition(int \$id_lang, int \$limit = 10): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . '{$moduleName}_{$entity_name}', 'oa')
            ->select('{$this->generateSelectFields($entity)}{$this->generateSelectFieldsLang($entity)}')
            ->orderBy('oa.position', 'ASC')
            ->setMaxResults(\$limit);
            
        " . ($this->hasMultilangFields($entity) ? "
        \$qb->leftJoin(
            'oa',
            _DB_PREFIX_ . '{$moduleName}_{$entity_name}_lang',
            'dcl',
            'dcl.id_{$moduleName}_{$entity_name} = oa.id_{$moduleName}_{$entity_name} AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \$id_lang);" : "") . "
        
        return \$qb->execute()->fetchAllAssociative();
    }";
        }

        return implode("\n", $methods);
    }

    private function generateSearchMethods(array $entity): string
    {
        if (!$this->hasSearchableFields($entity)) {
            return '';
        }

        $entityName = Str::ucfirst($entity['name']);
        $entity_name = Str::snake($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());
        $searchableFields = $this->getSearchableFields($entity);

        $searchConditions = [];
        foreach ($searchableFields as $field) {
            if ($field['isMultilang'] ?? false) {
                $searchConditions[] = "dcl.{$field['name']} LIKE :search";
            } else {
                $searchConditions[] = "oa.{$field['name']} LIKE :search";
            }
        }

        return "
    /**
     * Search {$entityName}s by text
     *
     * @param string \$searchTerm
     * @param int \$id_lang
     * @param int \$limit
     * @return array
     */
    public function search{$entityName}s(string \$searchTerm, int \$id_lang, int \$limit = 10): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . '{$moduleName}_{$entity_name}', 'oa')
            ->select('{$this->generateSelectFields($entity)}{$this->generateSelectFieldsLang($entity)}')
            ->setMaxResults(\$limit);
            
        " . ($this->hasMultilangFields($entity) ? "
        \$qb->leftJoin(
            'oa',
            _DB_PREFIX_ . '{$moduleName}_{$entity_name}_lang',
            'dcl',
            'dcl.id_{$moduleName}_{$entity_name} = oa.id_{$moduleName}_{$entity_name} AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \$id_lang);" : "") . "
        
        \$qb->andWhere('(" . implode(' OR ', $searchConditions) . ")')
           ->setParameter('search', '%' . \$searchTerm . '%');
        
        return \$qb->execute()->fetchAllAssociative();
    }";
    }

    private function generateAggregateMethods(array $entity): string
    {
        $methods = [];
        $entityName = Str::ucfirst($entity['name']);
        $entity_name = Str::snake($entity['name']);

        // Méthode de comptage total
        $methods[] = "
    /**
     * Count total {$entityName}s
     *
     * @return int
     */
    public function countTotal{$entityName}s(): int
    {
        return (int)\$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }";

        // Méthode de comptage des actifs
        if ($this->hasActiveField($entity)) {
            $methods[] = "
    /**
     * Count active {$entityName}s
     *
     * @return int
     */
    public function countActive{$entityName}s(): int
    {
        return (int)\$this->createQueryBuilder('u')
            ->select('count(u.id)')
            ->where('u.active = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }";
        }

        // Méthode pour obtenir la prochaine position
        if ($this->hasPositionField($entity)) {
            $methods[] = "
    /**
     * Get next position for {$entityName}
     *
     * @return int
     */
    public function getNextPosition(): int
    {
        \$result = \$this->createQueryBuilder('u')
            ->select('MAX(u.position)')
            ->getQuery()
            ->getSingleScalarResult();
            
        return (\$result ?? 0) + 1;
    }";
        }

        return implode("\n", $methods);
    }

    private function generateRelationMethods(array $entity): string
    {
        $methods = [];
        $moduleName = Str::snake($this->config->getModuleName());
        $entityName = Str::ucfirst($entity['name']);
        $entity_name = Str::snake($entity['name']);
        $hasMultilang = $this->hasMultilangFields($entity);

        // Générer une méthode getChoices() pour permettre aux autres formulaires
        // de proposer cette entité dans un dropdown
        $labelField = $this->getFirstStringField($entity);
        if ($labelField) {
            $isLabelMultilang = $labelField['isMultilang'] ?? false;
            $labelColumn = $isLabelMultilang ? "dcl.{$labelField['name']}" : "oa.{$labelField['name']}";

            $methods[] = "
    /**
     * Get {$entityName} choices for form dropdowns
     *
     * @return array
     */
    public function get{$entityName}Choices(): array
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder()
            ->from(_DB_PREFIX_ . '{$moduleName}_{$entity_name}', 'oa')
            ->select('oa.id_{$moduleName}_{$entity_name}, {$labelColumn}');" .
            ($isLabelMultilang ? "

        \$qb->leftJoin(
            'oa',
            _DB_PREFIX_ . '{$moduleName}_{$entity_name}_lang',
            'dcl',
            'dcl.id_{$moduleName}_{$entity_name} = oa.id_{$moduleName}_{$entity_name} AND dcl.id_lang = :id_lang'
        )->setParameter('id_lang', \\Context::getContext()->language->id);" : "") . "

        \$results = \$qb->executeQuery()->fetchAllAssociative();
        \$choices = [];
        foreach (\$results as \$row) {
            \$choices[\$row['{$labelField['name']}']] = (int) \$row['id_{$moduleName}_{$entity_name}'];
        }
        return \$choices;
    }";
        }

        return implode("\n", $methods);
    }

    private function getFirstStringField(array $entity): ?array
    {
        foreach ($entity['fields'] as $field) {
            if (in_array($field['type'], ['string']) && $field['name'] !== 'id') {
                return $field;
            }
        }
        // Fallback: any text field
        foreach ($entity['fields'] as $field) {
            if (in_array($field['type'], ['string', 'text']) && $field['name'] !== 'id') {
                return $field;
            }
        }
        return null;
    }

    private function getPhpType(string $type): string
    {
        switch ($type) {
            case 'integer':
                return 'int';
            case 'decimal':
                return 'float';
            case 'boolean':
                return 'bool';
            case 'date':
            case 'datetime':
                return '\\DateTime';
            default:
                return 'string';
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

    private function hasActiveField(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'active' && $field['type'] === 'boolean') {
                return true;
            }
        }
        return false;
    }

    private function hasPositionField(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'position') {
                return true;
            }
        }
        return isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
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

    private function hasDateFields(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (in_array($field['type'], ['date', 'datetime'])) {
                return true;
            }
        }
        return false;
    }

    private function hasRelationFields(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (str_contains(strtolower($field['name']), '_id') && $field['name'] !== 'id') {
                return true;
            }
        }
        return false;
    }

    private function hasSearchableFields(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (in_array($field['type'], ['string', 'text'])) {
                return true;
            }
        }
        return false;
    }

    private function getSearchableFields(array $entity): array
    {
        $searchableFields = [];
        foreach ($entity['fields'] as $field) {
            if (in_array($field['type'], ['string', 'text'])) {
                $searchableFields[] = $field;
            }
        }
        return $searchableFields;
    }
}
