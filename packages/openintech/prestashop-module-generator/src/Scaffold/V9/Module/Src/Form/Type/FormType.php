<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\Form\Type;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class FormType implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer les EntityFormType pour les entités
        $entities = $this->config->getEntities();
        if (!empty($entities)) {
            foreach ($entities as $entity) {
                $stubs[] = $this->getFormTypeStub($entity);

                // Générer les RepeaterItemType pour TOUS les repeaters (sub_entity ET json)
                foreach ($entity['fields'] ?? [] as $field) {
                    if ($field['type'] === 'repeater') {
                        $stubs[] = $this->getRepeaterItemFormTypeStub($entity, $field);
                    }
                }
            }
        }

        // Générer les ConfigurationFormType pour les contrôleurs de configuration
        $adminControllers = $this->config->getAdminControllers();
        if (!empty($adminControllers)) {
            foreach ($adminControllers as $controller) {
                // Générer uniquement pour les contrôleurs de configuration
                if (isset($controller['isConfigController']) && $controller['isConfigController']) {
                    $stubs[] = $this->getConfigurationFormTypeStub($controller);
                }
            }
        }

        return $stubs;
    }

    public function getFormTypeStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'Type');
        $stub->setExt('php');
        $stub->setReplaces($this->getFormTypeReplaces($entity));
        $stub->setConditions($this->getFormTypeConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getConfigurationFormTypeStub(array $controller): Stub
    {
        $configurationFormTypeName = Str::ucfirst(
            Str::replaceFirst(
                'Admin',
                '',
                Str::replaceFirst('Controller', '', $controller['name'])
            )
        );
        $stub = new Stub();
        $stub->setFrom($this->getConfigurationStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($configurationFormTypeName.'Type');
        $stub->setExt('php');
        $stub->setReplaces($this->getConfigurationFormTypeReplaces($controller));
        $stub->setConditions($this->getConfigurationFormTypeConditions($controller));
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getRepeaterItemFormTypeStub(array $entity, array $field): Stub
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $ChildName = Str::ucfirst(Str::camel($field['name']));
        $fullName = $EntityName . $ChildName;

        $subFields = $field['repeaterFields'] ?? [];
        $fields = $this->generateFormFields($subFields, 'entity', '', '', $fullName);
        $imports = $this->generateImports($subFields, 'entity', '', false);

        $stub = new Stub();
        $stub->setFrom($this->getRepeaterItemStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($fullName . 'Type');
        $stub->setExt('php');
        $stub->setReplaces([
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'EntityName' => $fullName,
            'entityName' => Str::camel($entity['name']) . $ChildName,
            'fields' => $fields,
            'imports' => $imports,
        ]);
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getRepeaterItemStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Form/Type/RepeaterItemType.stub';
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Form/Type/FormType.stub';
    }

    private function getConfigurationStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Form/Type/ConfigurationFormType.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Form/Type';
    }

    private function getFormTypeReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $hasImage = $this->hasImageUploader($entity);
        $fields = $this->generateFormFields($entity['fields'], 'entity', '', '', $EntityName);

        // Ajouter les champs de relation ManyToOne
        $relationFields = $this->generateRelationFields($entity);
        if (!empty($relationFields)) {
            $fields .= "\n\n        " . $relationFields;
        }

        $imports = $this->generateImports(
            $entity['fields'],
            'entity',
            '',
            $hasImage
        );

        // Ajouter l'import ChoiceType si des relations existent
        if (!empty($entity['relations'])) {
            $choiceImport = 'use Symfony\Component\Form\Extension\Core\Type\ChoiceType;';
            if (!str_contains($imports, $choiceImport)) {
                $imports .= "\n" . $choiceImport;
            }
        }

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'fields' => $fields,
            'imports' => $imports
        ];
    }

    private function getConfigurationFormTypeReplaces(array $controller): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $configurationFormTypeName = Str::ucfirst(
            Str::replaceFirst(
                'Admin',
                '',
                Str::replaceFirst('Controller', '', $controller['name'])
            )
        );

        $configFields = $controller['configFields'] ?? [];
        $fields = $this->generateFormFields($configFields, 'configuration', $configurationFormTypeName, $controller['name']);
        $imports = $this->generateImports($configFields, 'configuration', $configurationFormTypeName, false);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'ConfigurationFormTypeName' => $configurationFormTypeName,
            'fields' => $fields,
            'imports' => $imports
        ];
    }

    private function getFormTypeConditions(array $entity): array
    {
        $hasImage = $this->hasImageUploader($entity);

        return [
            'hasImage' => $hasImage
        ];
    }

    private function getConfigurationFormTypeConditions(array $controller): array
    {
        $configFields = $controller['configFields'] ?? [];
        $hasImage = $this->hasImageField($configFields);
        $hasMultistore = $this->hasMultistoreField($configFields);

        return [
            'isMultistore' => $hasMultistore,
            'hasImageUploader' => $hasImage
        ];
    }

    private function hasImageField(array $fields): bool
    {
        foreach ($fields as $field) {
            if (
                $field['type'] === 'image' ||
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture')
            ) {
                return true;
            }
        }
        return false;
    }

    private function hasImageUploader(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'image') {
                return true;
            }
        }

        return isset($entity['hasMainImage']) && $entity['hasMainImage'];
    }

    private function hasMultistoreField(array $fields): bool
    {
        foreach ($fields as $field) {
            if (isset($field['isMultistore']) && $field['isMultistore']) {
                return true;
            }
        }
        return false;
    }

    private function generateFormFields(array $fields, string $context = 'entity', string $configurationFormTypeName = '', string $controllerName = '', string $entityName = ''): string
    {
        $fieldCodes = [];

        foreach ($fields as $field) {
            $fieldCode = $this->generateFormField($field, $context, $configurationFormTypeName, $controllerName, $entityName);
            if (!empty($fieldCode)) {
                $fieldCodes[] = $fieldCode;
            }
        }

        return implode("\n\n        ", $fieldCodes);
    }

    private function generateFormField(array $field, string $context = 'entity', string $configurationFormTypeName = '', string $originalControllerName = '', string $entityName = ''): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        
        if($context === 'configuration') {
            $fieldName = Str::upper($field['name']);
            $moduleName = Str::upper($this->config->getModuleName());
            $controllerName = Str::upper($configurationFormTypeName);
            $fieldName = "{$configurationFormTypeName}FormData::{$moduleName}_{$controllerName}_{$fieldName}";
        } else {
            $fieldName = "'" . $field['name'] . "'";
        }
        
        $fieldType = $field['type'];
        $isMultilang = $field['isMultilang'] ?? false;
        $isMultistore = $field['isMultistore'] ?? false;
        $isRichText = $field['isRichText'] ?? false;
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        // Cas spécial pour les champs de type "repeater"
        if ($fieldType === 'repeater') {
            return $this->generateRepeaterField($field, $context, $entityName);
        }

        // Cas spécial pour les champs de type "image"
        if ($fieldType === 'image') {
            return $this->generateImageField(
                $field, 
                $context, 
                $configurationFormTypeName,
                $isMultistore,
                $isMultilang,
                $originalControllerName
            );
        }

        // Cas spécial pour les champs de type "text"
        if ($isMultilang && (($fieldType === 'text' && $isRichText) || $fieldType === 'html')) {
            $code = "\$builder->add({$fieldName}, TranslateType::class, [";
            $code .= "\n            'type' => FormattedTextareaType::class,";
            $code .= "\n            'locales' => \$this->locales,";
            $code .= "\n            'hideTabs' => false,";
            $code .= "\n            'required' => false,";
            $code .= "\n            'options' => [";
            $code .= "\n                'constraints' => [";
            $code .= "\n                    new CleanHtml([";
            $code .= "\n                        'message' => \$this->trans('This field is invalid', 'Admin.Notifications.Error'),";
            $code .= "\n                    ]),";
            $code .= "\n                ],";
            $code .= "\n            ],";
            $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $field['name'])) . "', 'Modules.$ModuleName.Admin')";
            $code .= "\n        ]);";
            return $code;
        }

        // Traitement normal pour les autres types
        $formTypeClass = $this->getPrestaShopFormType($fieldType, $isMultilang, $isRichText);
        $constraints = $this->getFieldConstraints($field, $isRichText);
        $options = $this->getFieldOptions($field, $context, $isRichText);

        // Générer le code du champ
        $code = "\$builder->add({$fieldName}, {$formTypeClass}::class, [";
        $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $field['name'])) . "', 'Modules.$ModuleName.Admin'),";

        // Ajouter les options spécifiques
        foreach ($options as $key => $value) {
            $code .= "\n            '{$key}' => {$value},";
        }

        // Ajouter les contraintes
        if (!empty($constraints)) {
            $code .= "\n            'constraints' => [";
            foreach ($constraints as $constraint) {
                $code .= "\n                {$constraint},";
            }
            $code .= "\n            ],";
        }

        $code .= "\n        ]);";

        return $code;
    }

    private function generateImageField(
        array $field, 
        string $context, 
        string $configurationFormTypeName = '',
        bool $isMultistore = false,
        bool $isMultilang = false,
        string $originalControllerName = ''
    ): string
    {
        $fieldName = $field['name'];
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());

        if($context === 'configuration') {
            $fieldName = Str::upper($field['name']);
            $UpperModuleName = Str::upper($this->config->getModuleName());
            $controllerName = Str::upper($configurationFormTypeName);
            $fieldName = "{$configurationFormTypeName}FormData::{$UpperModuleName}_{$controllerName}_{$fieldName}";
        } else {
            $fieldName = "'" . $field['name'] . "'";
        }

        if ($context === 'configuration') {
            $fieldNamePreview = Str::upper($field['name']).'_PREVIEW';
            $lowerFieldName = Str::lower($field['name']);
            // Pour les contrôleurs de configuration
            $code = "\$builder->add({$fieldName}, FileType::class, [";
            $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $field['name'])) . "', 'Modules.$ModuleName.Admin'),";
            $code .= "\n            'required' => false,";
            $code .= "\n        ]);";
            $code .= "\n        ";
            $code .= "\n        \$destination = {$fieldName};";
            if($isMultistore) {
                $code .= "\n        \$destination .= '_shop_' . \Context::getContext()->shop->id;";
            }
            if($isMultilang) {
                $code .= "\n        \$destination .= '_lang_' . \Context::getContext()->language->id;";
            }
            $originalControllerName = Str::lower($originalControllerName);
            $code .= "\n\n        // Afficher l'image existante si elle existe";
            $code .= "\n        if (file_exists(_PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . \$destination  . '.jpg')) {";
            $code .= "\n            \$builder->add('{$fieldNamePreview}', CustomContentType::class, [";
            $code .= "\n                'required' => false,";
            $code .= "\n                'template' => '@Modules/{$moduleName}/views/templates/admin/{$originalControllerName}_cover_upload_image.html.twig',";
            $code .= "\n                'data' => [";
            $code .= "\n                    'imageUrl' => _MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . \$destination . '.jpg?time=' . time(),";
            $code .= "\n                    'imageName' => \$destination,";
            $code .= "\n                ],";
            $code .= "\n            ]);";
            $code .= "\n        }";
        } else {
            // Pour les entités (comportement existant)
            $entityName = Str::camel($this->config->getModuleName());
            $code = "\$builder->add('{$fieldName}', FileType::class, [";
            $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $field['name'])) . "', 'Modules.$ModuleName.Admin'),";
            $code .= "\n            'required' => false,";
            $code .= "\n        ]);";
            $code .= "\n\n        \$id = \$options['data']['{$entityName}Id'] ?? null;";
            $code .= "\n        if (\$id && file_exists(_PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . '{$entityName}/' . \$id . '.jpg')) {";
            $code .= "\n            \$builder->add('{$fieldName}_preview', CustomContentType::class, [";
            $code .= "\n                'required' => false,";
            $code .= "\n                'template' => '@Modules/{$moduleName}/views/templates/admin/{$entityName}_upload_image.html.twig',";
            $code .= "\n                'data' => [";
            $code .= "\n                    '{$entityName}Id' => \$id,";
            $code .= "\n                    'imageUrl' => _MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . '{$entityName}/' . \$id . '.jpg?time=' . time(),";
            $code .= "\n                ],";
            $code .= "\n            ]);";
            $code .= "\n        }";
        }

        return $code;
    }

    private function generateRepeaterField(array $field, string $context, string $entityName = ''): string
    {
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $fieldName = "'" . $field['name'] . "'";
        $childTypeName = $entityName . Str::ucfirst(Str::camel($field['name'])) . 'Type';

        // Both modes (sub_entity AND json) use CollectionType for proper UX
        // The difference is only in storage (table vs JSON column), not in the form
        $code = "\$builder->add({$fieldName}, CollectionType::class, [";
        $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $field['name'])) . "', 'Modules.$ModuleName.Admin'),";
        $code .= "\n            'entry_type' => {$childTypeName}::class,";
        $code .= "\n            'entry_options' => ['label' => false],";
        $code .= "\n            'allow_add' => true,";
        $code .= "\n            'allow_delete' => true,";
        $code .= "\n            'by_reference' => false,";
        $code .= "\n            'required' => false,";
        $code .= "\n            'prototype' => true,";
        $code .= "\n        ]);";

        return $code;
    }

    private function getPrestaShopFormType(string $type, bool $isMultilang, bool $isRichText = false): string
    {
        if ($isMultilang) {
            return match ($type) {
                'text' => 'TranslateType',
                'html' => 'TranslateType',
                'string' => 'TranslatableType',
                default => 'TranslatableType'
            };
        }

        return match ($type) {
            'string' => 'TextType',
            'text' => $isRichText ? 'FormattedTextareaType' : 'TextareaType',
            'html' => 'FormattedTextareaType',
            'integer' => 'NumberType',
            'decimal' => 'MoneyType',
            'date' => 'DatePickerType',
            'boolean' => 'SwitchType',
            'enum' => 'ChoiceType',
            'image' => 'FileType',
            default => 'TextType'
        };
    }

    private function getFieldConstraints(array $field, $isRichText = false): array
    {
        $constraints = [];
        $type = $field['type'];

        // Contraintes de base selon le type
        switch ($type) {
            case 'integer':
                //$constraints[] = 'new Type("integer")';
                //$constraints[] = 'new PositiveOrZero()';
                break;
            case 'decimal':
                $constraints[] = 'new Type("numeric")';
                $constraints[] = 'new PositiveOrZero()';
                break;
            case 'text':
                if ($isRichText) {
                    $constraints[] = 'new CleanHtml()';
                }
                break;
            case 'html':
                $constraints[] = 'new CleanHtml()';
                break;
            case 'boolean':
                $constraints[] = 'new Type("bool")';
                break;
        }

        // Contrainte NotBlank pour les champs requis (exemple basique)
        if (!in_array($field['name'], ['active', 'position'])) {
            //$constraints[] = 'new NotBlank()';
        }

        return $constraints;
    }

    private function getFieldOptions(array $field, string $context = 'entity', $isRichText = false): array
    {
        $options = [];
        $type = $field['type'];
        $isMultilang = $field['isMultilang'] ?? false;

        // Options communes
        $options['required'] = 'false';

        // Options spécifiques selon le type
        switch ($type) {
            case 'enum':
                if (!empty($field['enumValues'])) {
                    $enumValues = explode(',', $field['enumValues']);
                    $choices = [];
                    foreach ($enumValues as $value) {
                        $value = trim($value);
                        $choices[] = "'{$value}' => '{$value}'";
                    }
                    $options['choices'] = '[' . implode(', ', $choices) . ']';
                }
                break;

            case 'decimal':
                $options['currency'] = '$this->defaultCurrency->iso_code';
                break;

            case 'boolean':
                $options['choices'] = '[
                $this->trans(\'Yes\', \'Admin.Global\') => true,
                $this->trans(\'No\', \'Admin.Global\') => false,
            ]';
                break;

            case 'text':
                if ($isRichText) {
                    $options['type'] = 'FormattedTextareaType::class';
                }
                break;
            case 'html':
                if ($isMultilang) {
                    $options['type'] = 'FormattedTextareaType::class';
                }
                break;

            case 'string':
                if ($isMultilang) {
                    $options['type'] = 'TextType::class';
                }
                break;
        }

        // Options pour les champs multilingues
        if ($isMultilang) {
            $options['locales'] = '$this->locales';
            //$options['hideTabs'] = 'false';
        }

        return $options;
    }

    private function generateImports(array $fields, string $context = 'entity', string $configurationFormTypeName = '', bool $hasImage = false): string
    {
        $imports = [];
        $usedTypes = [];
        $hasMultilang = false;

        // Analyser les types utilisés
        foreach ($fields as $field) {
            $fieldType = $field['type'];
            $isMultilang = $field['isMultilang'] ?? false;

            if ($isMultilang) {
                $hasMultilang = true;
            }

            if ($fieldType === 'image') {
                $hasImage = true;
            }

            $usedTypes[] = $fieldType;
        }

        if($context === 'configuration') {
            $AuthorName = Str::ucfirst($this->config->getAuthorName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Form\\Data\\{$configurationFormTypeName}FormData;";
        }

        // Imports de base toujours nécessaires
        $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslatorAwareType;';

        // Imports pour les contraintes de validation
        $imports[] = 'use PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\NotBlank;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\PositiveOrZero;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\Type;';

        // Imports selon les types utilisés
        $typeImports = $this->getTypeImports($usedTypes, $hasMultilang);
        $imports = array_merge($imports, $typeImports);

        // Imports pour les images si nécessaire
        if ($hasImage) {
            $imports[] = 'use PrestaShopBundle\Form\Admin\Type\CustomContentType;';
            $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\FileType;';
            $AuthorName = Str::ucfirst($this->config->getAuthorName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Uploader\\CustomImageUploader;";
        }

        // Trier et dédupliquer les imports
        $imports = array_unique($imports);
        sort($imports);

        return implode("\n", $imports);
    }

    private function getTypeImports(array $usedTypes, bool $hasMultilang): array
    {
        $imports = [];
        $uniqueTypes = array_unique($usedTypes);

        foreach ($uniqueTypes as $type) {
            switch ($type) {
                case 'string':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\TextType;';
                    break;
                case 'text':
                case 'html':
                    $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslateType;';
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\TextareaType;';
                    $imports[] = 'use PrestaShopBundle\Form\Admin\Type\FormattedTextareaType;';
                    break;
                case 'integer':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\NumberType;';
                    break;
                case 'decimal':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\MoneyType;';
                    break;
                case 'date':
                    $imports[] = 'use PrestaShopBundle\Form\Admin\Type\DatePickerType;';
                    break;
                case 'boolean':
                    $imports[] = 'use PrestaShopBundle\Form\Admin\Type\SwitchType;';
                    break;
                case 'enum':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\ChoiceType;';
                    break;
                case 'image':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\FileType;';
                    break;
                case 'repeater':
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\CollectionType;';
                    break;
            }
        }

        // Import pour les champs multilingues
        if ($hasMultilang) {
            $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslatableType;';
        }

        return $imports;
    }

    private function generateRelationFields(array $entity): string
    {
        $relations = $entity['relations'] ?? [];
        if (empty($relations)) {
            return '';
        }

        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::snake($this->config->getModuleName());
        $fieldCodes = [];

        foreach ($relations as $relation) {
            if ($relation['type'] !== 'many_to_one') {
                continue;
            }

            $fieldName = 'id_' . $relation['fieldName'];
            $targetEntityName = Str::snake($relation['targetEntity']);
            $label = Str::title(str_replace('_', ' ', $relation['fieldName']));

            // Chercher le premier champ string de l'entité cible pour le label du dropdown
            $targetEntity = $this->config->getEntityByName($relation['targetEntity']);
            $labelField = 'id_' . $moduleName . '_' . $targetEntityName;
            $isTargetMultilang = false;
            if ($targetEntity) {
                foreach ($targetEntity['fields'] ?? [] as $f) {
                    if (in_array($f['type'], ['string']) && ($f['name'] ?? '') !== 'id') {
                        $labelField = $f['name'];
                        $isTargetMultilang = !empty($f['isMultilang']);
                        break;
                    }
                }
            }

            $tableName = $moduleName . '_' . $targetEntityName;
            $pkColumn = 'id_' . $moduleName . '_' . $targetEntityName;

            // Générer le code inline pour charger les choices via Db::getInstance()
            $code = "// Relation: {$relation['fieldName']} -> {$relation['targetEntity']}\n";

            if ($isTargetMultilang) {
                $code .= "        \$sql{$relation['fieldName']} = 'SELECT rel.{$pkColumn}, rl.{$labelField} FROM ' . _DB_PREFIX_ . '{$tableName} rel';\n";
                $code .= "        \$sql{$relation['fieldName']} .= ' LEFT JOIN ' . _DB_PREFIX_ . '{$tableName}_lang rl ON rl.{$pkColumn} = rel.{$pkColumn} AND rl.id_lang = ' . (int) \\Context::getContext()->language->id;\n";
            } else {
                $code .= "        \$sql{$relation['fieldName']} = 'SELECT rel.{$pkColumn}, rel.{$labelField} FROM ' . _DB_PREFIX_ . '{$tableName} rel';\n";
            }

            $code .= "        \${$relation['fieldName']}Choices = [];\n";
            $code .= "        \${$relation['fieldName']}Rows = \\Db::getInstance()->executeS(\$sql{$relation['fieldName']});\n";
            $code .= "        if (\${$relation['fieldName']}Rows) {\n";
            $code .= "            foreach (\${$relation['fieldName']}Rows as \$row) {\n";
            $code .= "                \${$relation['fieldName']}Choices[\$row['{$labelField}']] = (int) \$row['{$pkColumn}'];\n";
            $code .= "            }\n";
            $code .= "        }\n\n";

            $code .= "        \$builder->add('{$fieldName}', ChoiceType::class, [\n";
            $code .= "            'label' => \$this->trans('{$label}', 'Modules.{$ModuleName}.Admin'),\n";
            $code .= "            'required' => false,\n";
            $code .= "            'choices' => \${$relation['fieldName']}Choices,\n";
            $code .= "        ]);";

            $fieldCodes[] = $code;
        }

        return implode("\n\n        ", $fieldCodes);
    }
}
