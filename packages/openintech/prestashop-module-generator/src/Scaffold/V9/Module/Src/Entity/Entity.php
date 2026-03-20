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
            default:
                return 'string';
        }
    }
}
