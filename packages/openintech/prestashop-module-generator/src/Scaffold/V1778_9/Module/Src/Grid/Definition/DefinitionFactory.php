<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Grid\Definition;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class DefinitionFactory implements ModuleSubInterface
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
            $stubs[] = $this->getDefinitionFactoryStub($entity);
        }

        return $stubs;
    }

    public function getDefinitionFactoryStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'DefinitionFactory');
        $stub->setExt('php');
        $stub->setReplaces($this->getDefinitionFactoryReplaces($entity));
        $stub->setConditions($this->getDefinitionFactoryConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Grid/Definition/Factory/DefinitionFactory.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Grid/Definition/Factory';
    }

    private function getDefinitionFactoryReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $moduleNameLower = Str::lower($this->config->getModuleName());
        $entityNameLower = Str::lower($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'moduleNameLower' => $moduleNameLower,
            'entityNameLower' => $entityNameLower,
            'imports' => $this->generateImports($entity),
            'columns' => $this->generateColumns($entity),
            'filters' => $this->generateFilters($entity)
        ];
    }

    private function getDefinitionFactoryConditions(array $entity): array
    {
        return [
            'hasImage' => $this->hasImageFields($entity),
            'hasActive' => $this->hasActiveField($entity),
            'hasPosition' => $this->hasPositionField($entity)
        ];
    }

    private function generateImports(array $entity): string
    {
        $imports = [];
        $usedTypes = [];

        foreach ($entity['fields'] as $field) {
            // Ignorer les champs déjà gérés
            if (in_array($field['name'], ['id', 'active', 'position'])) {
                continue;
            }

            $columnType = $this->getColumnTypeForField($field);
            if ($columnType && !in_array($columnType, $usedTypes)) {
                $imports[] = "use PrestaShop\\PrestaShop\\Core\\Grid\\Column\\Type\\Common\\{$columnType};";
                $usedTypes[] = $columnType;
            }

            // Imports pour les filtres
            $filterType = $this->getFilterTypeForField($field);
            if ($filterType && !in_array($filterType, $usedTypes)) {
                if ($filterType === 'YesAndNoChoiceType') {
                    // Déjà géré dans le stub avec condition hasActive
                } elseif ($filterType === 'NumberType') {
                    $imports[] = "use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;";
                } elseif ($filterType === 'DateType') {
                    $imports[] = "use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;";
                }
                $usedTypes[] = $filterType;
            }
        }

        return implode("\n", $imports);
    }

    private function generateColumns(array $entity): string
    {
        $columns = [];
        
        foreach ($entity['fields'] as $field) {
            // Ignorer les champs déjà gérés dans le stub
            if (
                in_array($field['name'], ['id', 'active', 'position']) ||
                $field['type'] === 'html' || 
                (isset($field['isRichText']) && $field['isRichText'])
            ) {
                continue;
            }

            $columnType = $this->getColumnTypeForField($field);
            $fieldName = $field['name'];
            $translationKey = $this->getTranslationKeyForField($field);

            if ($columnType === 'DataColumn') {
                $columns[] = "->add((new DataColumn('{$fieldName}'))
                ->setName(\$this->trans('{$translationKey}', [], 'Admin.Global'))
                ->setOptions([
                    'field' => '{$fieldName}',
                ])
            )";
            } elseif ($columnType === 'DateTimeColumn') {
                $columns[] = "->add((new DateTimeColumn('{$fieldName}'))
                ->setName(\$this->trans('{$translationKey}', [], 'Admin.Global'))
                ->setOptions([
                    'field' => '{$fieldName}',
                    'format' => 'Y-m-d H:i:s',
                ])
            )";
            } elseif ($columnType === 'HtmlColumn') {
                $columns[] = "->add((new HtmlColumn('{$fieldName}'))
                ->setName(\$this->trans('{$translationKey}', [], 'Admin.Global'))
                ->setOptions([
                    'field' => '{$fieldName}',
                ])
            )";
            } elseif ($columnType === 'BadgeColumn') {
                $columns[] = "->add((new BadgeColumn('{$fieldName}'))
                ->setName(\$this->trans('{$translationKey}', [], 'Admin.Global'))
                ->setOptions([
                    'field' => '{$fieldName}',
                    'color_field' => '{$fieldName}',
                ])
            )";
            }
        }

        return implode("\n            ", $columns);
    }

    private function generateFilters(array $entity): string
    {
        $filters = [];

        foreach ($entity['fields'] as $field) {
            // Ignorer les champs déjà gérés
            if (
                in_array($field['name'], ['id', 'active', 'position']) ||
                $field['type'] === 'html' || 
                (isset($field['isRichText']) && $field['isRichText'])
            ) {
                continue;
            }

            $filterType = $this->getFilterTypeForField($field);
            $fieldName = $field['name'];
            $translationKey = $this->getTranslationKeyForField($field);

            if ($filterType === 'TextType') {
                $filters[] = "->add(
                (new Filter('{$fieldName}', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => \$this->trans('{$translationKey}', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('{$fieldName}')
            )";
            } elseif ($filterType === 'NumberType') {
                $filters[] = "->add(
                (new Filter('{$fieldName}', NumberType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => \$this->trans('{$translationKey}', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('{$fieldName}')
            )";
            } elseif ($filterType === 'DateType') {
                $filters[] = "->add(
                (new Filter('{$fieldName}', DateType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'widget' => 'single_text',
                        'attr' => [
                            'placeholder' => \$this->trans('{$translationKey}', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('{$fieldName}')
            )";
            }
        }

        return implode("\n            ", $filters);
    }

    private function getColumnTypeForField(array $field): string
    {
        switch ($field['type']) {
            case 'string':
            case 'text':
            case 'html':
                return 'DataColumn';
            case 'integer':
            case 'decimal':
                return 'DataColumn';
            case 'date':
            case 'datetime':
                return 'DateTimeColumn';
            case 'boolean':
                return 'BadgeColumn';
            case 'enum':
                return 'BadgeColumn';
            default:
                return 'DataColumn';
        }
    }

    private function getFilterTypeForField(array $field): string
    {
        switch ($field['type']) {
            case 'string':
            case 'text':
            case 'enum':
                return 'TextType';
            case 'integer':
            case 'decimal':
                return 'NumberType';
            case 'date':
            case 'datetime':
                return 'DateType';
            case 'boolean':
                return 'YesAndNoChoiceType';
            default:
                return 'TextType';
        }
    }

    private function getTranslationKeyForField(array $field): string
    {
        // Convertir le nom du champ en titre lisible
        $name = $field['name'];
        $name = str_replace('_', ' ', $name);
        $name = ucwords($name);
        return $name;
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
}
