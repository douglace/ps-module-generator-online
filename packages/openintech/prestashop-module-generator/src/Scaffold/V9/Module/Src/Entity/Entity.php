<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\Entity;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

class Entity implements ModuleSubInterface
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
            // Génération de l'entité principale (toujours)
            $stubs[] = $this->getEntityStub($entity);

            // Génération de l'entité langue (uniquement si multilangue)
            if (! empty($entity['isMultilang'])) {
                $stubs[] = $this->getEntityLangStub($entity);
            }

            // Génération de l'entité Image pour la galerie
            if (! empty($entity['hasImageGallery'])) {
                $stubs[] = $this->getGalleryImageEntityStub($entity);
                if (! empty($entity['galleryHasLegend'])) {
                    $stubs[] = $this->getGalleryImageLangEntityStub($entity);
                }
            }

            // Génération des entités enfant pour les repeater sub_entity
            foreach ($entity['fields'] ?? [] as $field) {
                if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                    $stubs[] = $this->getRepeaterChildEntityStub($entity, $field);

                    // Lang entity for child if any sub-field is multilang
                    $hasMultilangSubField = collect($field['repeaterFields'] ?? [])->contains('isMultilang', true);
                    if ($hasMultilangSubField) {
                        $stubs[] = $this->getRepeaterChildEntityLangStub($entity, $field);
                    }
                }
            }
        }

        return $stubs;
    }

    public function getEntityStub(array $entity): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $stub = new Stub;
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($ModuleName.Str::ucfirst($entity['name']));
        $stub->setExt('php');
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $replaces = $this->getBasicReplaces($entity);
        $replaces['properties'] = $this->generateProperties($entity, false, $isMultistore);
        $replaces['gettersAndSetters'] = $this->generateGettersAndSetters($entity, false, $isMultistore);

        $stub->setReplaces($replaces);
        $stub->setConditions([
            'hasLang' => ! empty($entity['isMultilang']),
        ]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    public function getEntityLangStub(array $entity): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $stub = new Stub;
        $stub->setFrom($this->getEntityLangStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($ModuleName.Str::ucfirst($entity['name']).'Lang');
        $stub->setExt('php');
        $replaces = $this->getBasicReplaces($entity);
        $replaces['properties'] = $this->generateProperties($entity, true, false);
        $replaces['gettersAndSetters'] = $this->generateGettersAndSetters($entity, true, false);

        $stub->setReplaces($replaces);
        $stub->setConditions([]);
        $stub->setCanGenerate(! empty($entity['isMultilang']));

        return $stub;
    }

    protected function getEntityStubPath(): string
    {
        return $this->config->getStubPath().'src/Entity/EntityName.stub';
    }

    protected function getEntityLangStubPath(): string
    {
        return $this->config->getStubPath().'src/Entity/EntityNameLang.stub';
    }

    protected function getModulePath(): string
    {
        return $this->config->getModulePath().'/src/Entity';
    }

    protected function getBasicReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $entityNameSnakeCase = Str::snake($entity['name']);
        $moduleName = Str::snake($this->config->getModuleName());
        $tableNameWithPrefix = 'ps_'.$moduleName.'_'.$entity['name'];

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'entityNameSnakeCase' => $entityNameSnakeCase,
            'tableNameWithPrefix' => $tableNameWithPrefix,
        ];
    }

    protected function generateProperties(array $entity, bool $forLang, bool $isMultistore): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $properties = [];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            // Repeater sub_entity: skip (relation is handled separately)
            if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                if (! $forLang) {
                    $properties[] = $this->generateRepeaterCollectionProperty($entity, $field);
                }
                continue;
            }

            // Pour le fichier d'entité principal, on exclut les champs multilingues
            // Pour le fichier d'entité langue, on inclut uniquement les champs multilingues
            $isFieldMultilang = ! empty($field['isMultilang']);

            if ($forLang && ! $isFieldMultilang) {
                continue;
            }

            if (! $forLang && $isFieldMultilang) {
                continue;
            }

            $properties[] = $this->generateProperty($field);
        }

        if ($isMultistore) {
            $properties[] = $this->generateProperty([
                'name' => 'id_shop',
                'type' => 'integer',
                'isMultistore' => true,
            ]);
        }

        if ($hasSortPosition && ! $forLang) {
            $properties[] = $this->generateProperty([
                'name' => 'position',
                'type' => 'integer',
                'isMultistore' => false,
            ]);
        }

        // Relations between entities
        if (! $forLang) {
            foreach ($entity['relations'] ?? [] as $relation) {
                $properties[] = $this->generateRelationProperty($relation);
            }
        }

        // Image gallery collection
        if (! $forLang && ! empty($entity['hasImageGallery'])) {
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $EntityName = Str::ucfirst($entity['name']);
            $imageClass = $ModuleName . $EntityName . 'Image';
            $properties[] = "/**
     * @ORM\OneToMany(targetEntity=\"{$imageClass}\", mappedBy=\"parent\", cascade={\"persist\", \"remove\"}, orphanRemoval=true)
     * @ORM\OrderBy({\"position\" = \"ASC\"})
     */
    private \Doctrine\Common\Collections\Collection \$images;";
        }

        return implode("\n\n    ", $properties);
    }

    protected function generateProperty(array $field): string
    {
        $name = $field['name'];
        $type = $field['type'];

        $phpType = $this->mapTypeToPhpType($type);
        $ormType = $this->mapTypeToOrmType($type);

        $nullable = in_array($type, ['text', 'html']) ? '?' : '';
        $default = $this->getPropertyDefault($phpType, $nullable);

        return "/**
     * @ORM\Column(name=\"{$name}\", type=\"{$ormType}\")
     */
    private {$nullable}{$phpType} \${$name}{$default};";
    }

    protected function getPropertyDefault(string $phpType, string $nullable): string
    {
        if ($nullable === '?') {
            return ' = null';
        }

        return match ($phpType) {
            'string' => " = ''",
            'int' => ' = 0',
            'float' => ' = 0.0',
            'bool' => ' = false',
            'array' => ' = []',
            default => '',
        };
    }

    protected function generateGettersAndSetters(array $entity, bool $forLang, bool $isMultistore = false): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $methods = [];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            // Repeater sub_entity: generate collection getter only (no setter)
            if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                if (! $forLang) {
                    $methods[] = $this->generateRepeaterCollectionGetter($field, $entity);
                }
                continue;
            }

            // Pour le fichier d'entité principal, on exclut les champs multilingues
            // Pour le fichier d'entité langue, on inclut uniquement les champs multilingues
            $isFieldMultilang = ! empty($field['isMultilang']);

            if ($forLang && ! $isFieldMultilang) {
                continue;
            }

            if (! $forLang && $isFieldMultilang) {
                continue;
            }

            $methods[] = $this->generateGetter($field, $entity);
            $methods[] = $this->generateSetter($field, $entity);
        }

        if ($isMultistore) {
            $methods[] = $this->generateGetter([
                'name' => 'id_shop',
                'type' => 'integer',
            ], $entity);
            $methods[] = $this->generateSetter([
                'name' => 'id_shop',
                'type' => 'integer',
            ], $entity);
        }

        if ($hasSortPosition && ! $forLang) {
            $methods[] = $this->generateGetter([
                'name' => 'position',
                'type' => 'integer',
            ], $entity);
            $methods[] = $this->generateSetter([
                'name' => 'position',
                'type' => 'integer',
            ], $entity);
        }

        // Relation getters/setters
        if (! $forLang) {
            foreach ($entity['relations'] ?? [] as $relation) {
                $methods[] = $this->generateRelationGetter($relation);
                $methods[] = $this->generateRelationSetter($relation);
            }
        }

        // Image gallery getter
        if (! $forLang && ! empty($entity['hasImageGallery'])) {
            $methods[] = "public function getImages(): \Doctrine\Common\Collections\Collection
    {
        return \$this->images;
    }";
        }

        return implode("\n\n    ", $methods);
    }

    protected function generateGetter(array $field, array $entity): string
    {
        $name = $field['name'];
        $type = $field['type'];
        $phpType = $this->mapTypeToPhpType($type);
        $capitalizedName = Str::ucfirst(Str::camel($name));
        $entityName = Str::ucfirst($entity['name']);

        return "public function get{$capitalizedName}(): {$phpType}
    {
        return \$this->{$name};
    }";
    }

    protected function generateSetter(array $field, array $entity): string
    {
        $name = $field['name'];
        $type = $field['type'];
        $phpType = $this->mapTypeToPhpType($type);
        $capitalizedName = Str::ucfirst(Str::camel($name));
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $entityName = Str::ucfirst($entity['name']);
        $returnType = $ModuleName.(empty($field['isMultilang']) ? $entityName : $entityName.'Lang');

        return "public function set{$capitalizedName}({$phpType} \${$name}): self
    {
        \$this->{$name} = \${$name};
        return \$this;
    }";
    }

    protected function generateRepeaterCollectionProperty(array $entity, array $field): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $ChildName = $ModuleName . $EntityName . Str::ucfirst(Str::camel($field['name']));

        return "/**
     * @ORM\OneToMany(targetEntity=\"{$ChildName}\", mappedBy=\"parent\", cascade={\"persist\", \"remove\"}, orphanRemoval=true)
     * @ORM\OrderBy({\"position\" = \"ASC\"})
     */
    private \Doctrine\Common\Collections\Collection \${$field['name']};";
    }

    protected function generateRepeaterCollectionGetter(array $field, array $entity): string
    {
        $name = $field['name'];
        $capitalizedName = Str::ucfirst(Str::camel($name));

        return "public function get{$capitalizedName}(): \Doctrine\Common\Collections\Collection
    {
        return \$this->{$name};
    }";
    }

    public function getRepeaterChildEntityStub(array $entity, array $field): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $ChildName = Str::ucfirst(Str::camel($field['name']));
        $fullChildName = $ModuleName . $EntityName . $ChildName;

        // Build a virtual entity from repeater sub-fields
        $childEntity = [
            'name' => $EntityName . $ChildName,
            'fields' => $field['repeaterFields'] ?? [],
            'isMultilang' => false,
        ];

        $stub = new Stub;
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($fullChildName);
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces($entity);
        $replaces['EntityName'] = $EntityName . $ChildName;
        $replaces['entityName'] = Str::camel($entity['name']) . $ChildName;
        $replaces['entityNameSnakeCase'] = Str::snake($entity['name']) . '_' . Str::snake($field['name']);
        $replaces['tableNameWithPrefix'] = 'ps_' . Str::snake($this->config->getModuleName()) . '_' . Str::snake($entity['name']) . '_' . Str::snake($field['name']);

        // Generate properties: parent FK + position + sub-fields (non-multilang only)
        $parentProperty = $this->generateRepeaterParentProperty($entity);
        $positionProperty = $this->generateProperty(['name' => 'position', 'type' => 'integer']);
        $subFieldProperties = [];
        foreach ($field['repeaterFields'] ?? [] as $subField) {
            if (empty($subField['isMultilang'])) {
                $subFieldProperties[] = $this->generateProperty($subField);
            }
        }
        $replaces['properties'] = implode("\n\n    ", array_filter([$parentProperty, $positionProperty, ...$subFieldProperties]));

        // Generate getters/setters
        $methods = [];
        $methods[] = $this->generateRepeaterParentGetter($entity);
        $methods[] = $this->generateRepeaterParentSetter($entity);
        $methods[] = $this->generateGetter(['name' => 'position', 'type' => 'integer'], $childEntity);
        $methods[] = $this->generateSetter(['name' => 'position', 'type' => 'integer'], $childEntity);
        foreach ($field['repeaterFields'] ?? [] as $subField) {
            if (empty($subField['isMultilang'])) {
                $methods[] = $this->generateGetter($subField, $childEntity);
                $methods[] = $this->generateSetter($subField, $childEntity);
            }
        }
        $replaces['gettersAndSetters'] = implode("\n\n    ", $methods);

        $hasMultilangSubField = collect($field['repeaterFields'] ?? [])->contains('isMultilang', true);

        $stub->setReplaces($replaces);
        $stub->setConditions([
            'hasLang' => $hasMultilangSubField,
        ]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    public function getRepeaterChildEntityLangStub(array $entity, array $field): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $ChildName = Str::ucfirst(Str::camel($field['name']));
        $fullChildName = $ModuleName . $EntityName . $ChildName;

        $childEntity = [
            'name' => $EntityName . $ChildName,
            'fields' => $field['repeaterFields'] ?? [],
        ];

        $stub = new Stub;
        $stub->setFrom($this->getEntityLangStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($fullChildName . 'Lang');
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces($entity);
        $replaces['EntityName'] = $EntityName . $ChildName;
        $replaces['entityName'] = Str::camel($entity['name']) . $ChildName;

        // Only multilang sub-fields
        $properties = [];
        $methods = [];
        foreach ($field['repeaterFields'] ?? [] as $subField) {
            if (! empty($subField['isMultilang'])) {
                $properties[] = $this->generateProperty($subField);
                $methods[] = $this->generateGetter($subField, $childEntity);
                $methods[] = $this->generateSetter($subField, $childEntity);
            }
        }
        $replaces['properties'] = implode("\n\n    ", $properties);
        $replaces['gettersAndSetters'] = implode("\n\n    ", $methods);

        $stub->setReplaces($replaces);
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    protected function generateRepeaterParentProperty(array $entity): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $parentClass = $ModuleName . $EntityName;
        $moduleName = Str::snake($this->config->getModuleName());
        $entityName = Str::camel($entity['name']);

        return "/**
     * @ORM\ManyToOne(targetEntity=\"{$parentClass}\", inversedBy=\"\")
     * @ORM\JoinColumn(name=\"id_parent\", referencedColumnName=\"id_{$moduleName}_{$entityName}\", nullable=false, onDelete=\"CASCADE\")
     */
    private {$parentClass} \$parent;";
    }

    protected function generateRepeaterParentGetter(array $entity): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $parentClass = $ModuleName . $EntityName;

        return "public function getParent(): {$parentClass}
    {
        return \$this->parent;
    }";
    }

    public function getGalleryImageEntityStub(array $entity): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $imageName = $ModuleName . $EntityName . 'Image';

        $imageEntity = [
            'name' => $EntityName . 'Image',
            'fields' => [],
        ];

        $stub = new Stub;
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($imageName);
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces($entity);
        $replaces['EntityName'] = $EntityName . 'Image';
        $replaces['entityName'] = Str::camel($entity['name']) . 'Image';
        $replaces['entityNameSnakeCase'] = Str::snake($entity['name']) . '_image';
        $replaces['tableNameWithPrefix'] = 'ps_' . Str::snake($this->config->getModuleName()) . '_' . Str::snake($entity['name']) . '_image';

        $parentClass = $ModuleName . $EntityName;
        $moduleName = Str::snake($this->config->getModuleName());
        $entityName = Str::camel($entity['name']);

        $properties = [];
        $properties[] = "/**
     * @ORM\ManyToOne(targetEntity=\"{$parentClass}\", inversedBy=\"images\")
     * @ORM\JoinColumn(name=\"id_parent\", referencedColumnName=\"id_{$moduleName}_{$entityName}\", nullable=false, onDelete=\"CASCADE\")
     */
    private {$parentClass} \$parent;";
        $properties[] = $this->generateProperty(['name' => 'position', 'type' => 'integer']);
        $properties[] = $this->generateProperty(['name' => 'cover', 'type' => 'boolean']);

        $methods = [];
        $methods[] = "public function getParent(): {$parentClass} { return \$this->parent; }";
        $methods[] = "public function setParent({$parentClass} \$parent): self { \$this->parent = \$parent; return \$this; }";
        $methods[] = $this->generateGetter(['name' => 'position', 'type' => 'integer'], $imageEntity);
        $methods[] = $this->generateSetter(['name' => 'position', 'type' => 'integer'], $imageEntity);
        $methods[] = $this->generateGetter(['name' => 'cover', 'type' => 'boolean'], $imageEntity);
        $methods[] = $this->generateSetter(['name' => 'cover', 'type' => 'boolean'], $imageEntity);

        $replaces['properties'] = implode("\n\n    ", $properties);
        $replaces['gettersAndSetters'] = implode("\n\n    ", $methods);

        $stub->setReplaces($replaces);
        $stub->setConditions([
            'hasLang' => ! empty($entity['galleryHasLegend']),
        ]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    public function getGalleryImageLangEntityStub(array $entity): Stub
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);

        $imageEntity = [
            'name' => $EntityName . 'Image',
            'fields' => [
                ['name' => 'legend', 'type' => 'string', 'isMultilang' => true],
                ['name' => 'alt', 'type' => 'string', 'isMultilang' => true],
            ],
        ];

        $stub = new Stub;
        $stub->setFrom($this->getEntityLangStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($ModuleName . $EntityName . 'ImageLang');
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces($entity);
        $replaces['EntityName'] = $EntityName . 'Image';
        $replaces['entityName'] = Str::camel($entity['name']) . 'Image';

        $properties = [];
        $properties[] = $this->generateProperty(['name' => 'legend', 'type' => 'string']);
        $properties[] = $this->generateProperty(['name' => 'alt', 'type' => 'string']);

        $methods = [];
        foreach (['legend', 'alt'] as $fieldName) {
            $methods[] = $this->generateGetter(['name' => $fieldName, 'type' => 'string'], $imageEntity);
            $methods[] = $this->generateSetter(['name' => $fieldName, 'type' => 'string'], $imageEntity);
        }

        $replaces['properties'] = implode("\n\n    ", $properties);
        $replaces['gettersAndSetters'] = implode("\n\n    ", $methods);

        $stub->setReplaces($replaces);
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    protected function generateRelationProperty(array $relation): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $targetClass = $ModuleName . Str::ucfirst($relation['targetEntity']);
        $fieldName = $relation['fieldName'];
        $targetModuleName = Str::snake($this->config->getModuleName());
        $targetEntityName = Str::camel($relation['targetEntity']);

        if ($relation['type'] === 'many_to_one') {
            return "/**
     * @ORM\ManyToOne(targetEntity=\"{$targetClass}\")
     * @ORM\JoinColumn(name=\"id_{$fieldName}\", referencedColumnName=\"id_{$targetModuleName}_{$targetEntityName}\", nullable=true)
     */
    private ?{$targetClass} \${$fieldName} = null;";
        }

        // many_to_many
        $moduleName = Str::snake($this->config->getModuleName());
        $joinTable = 'ps_' . $moduleName . '_' . Str::snake($fieldName);

        return "/**
     * @ORM\ManyToMany(targetEntity=\"{$targetClass}\")
     * @ORM\JoinTable(name=\"{$joinTable}\")
     */
    private \Doctrine\Common\Collections\Collection \${$fieldName};";
    }

    protected function generateRelationGetter(array $relation): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $targetClass = $ModuleName . Str::ucfirst($relation['targetEntity']);
        $fieldName = $relation['fieldName'];
        $capitalizedName = Str::ucfirst(Str::camel($fieldName));

        if ($relation['type'] === 'many_to_one') {
            return "public function get{$capitalizedName}(): ?{$targetClass}
    {
        return \$this->{$fieldName};
    }";
        }

        return "public function get{$capitalizedName}(): \Doctrine\Common\Collections\Collection
    {
        return \$this->{$fieldName};
    }";
    }

    protected function generateRelationSetter(array $relation): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $targetClass = $ModuleName . Str::ucfirst($relation['targetEntity']);
        $fieldName = $relation['fieldName'];
        $capitalizedName = Str::ucfirst(Str::camel($fieldName));

        if ($relation['type'] === 'many_to_one') {
            return "public function set{$capitalizedName}(?{$targetClass} \${$fieldName}): self
    {
        \$this->{$fieldName} = \${$fieldName};
        return \$this;
    }";
        }

        // ManyToMany doesn't have a setter, just add/remove methods
        return "public function add{$capitalizedName}({$targetClass} \$item): self
    {
        if (!\$this->{$fieldName}->contains(\$item)) {
            \$this->{$fieldName}->add(\$item);
        }
        return \$this;
    }

    public function remove{$capitalizedName}({$targetClass} \$item): self
    {
        \$this->{$fieldName}->removeElement(\$item);
        return \$this;
    }";
    }

    protected function generateRepeaterParentSetter(array $entity): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $parentClass = $ModuleName . $EntityName;

        return "public function setParent({$parentClass} \$parent): self
    {
        \$this->parent = \$parent;
        return \$this;
    }";
    }

    protected function mapTypeToPhpType(string $type): string
    {
        switch ($type) {
            case 'integer':
                return 'int';
            case 'decimal':
                return 'float';
            case 'text':
            case 'html':
            case 'string':
            case 'enum':
                return 'string';
            case 'date':
                return '\DateTime';
            case 'boolean':
                return 'bool';
            case 'repeater':
                return 'array';
            default:
                return 'mixed';
        }
    }

    protected function mapTypeToOrmType(string $type): string
    {
        switch ($type) {
            case 'integer':
                return 'integer';
            case 'decimal':
                return 'decimal';
            case 'text':
                return 'text';
            case 'html':
                return 'text';
            case 'string':
            case 'enum':
                return 'string';
            case 'date':
                return 'datetime';
            case 'boolean':
                return 'boolean';
            case 'repeater':
                return 'json';
            default:
                return 'string';
        }
    }
}
