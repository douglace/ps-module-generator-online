<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Type;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class FormType implements ModuleSubInterface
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
            $stubs[] = $this->getFormTypeStub($entity);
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

    private function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Form/Type/FormType.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Form/Type';
    }

    private function getFormTypeReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $moduleName = Str::lower($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        $fields = $this->generateFormFields($entity);
        $imports = $this->generateImports($entity);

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

    private function getFormTypeConditions(array $entity): array
    {
        $hasImage = true;

        // Vérifier s'il y a des champs d'image
        foreach ($entity['fields'] as $field) {
            if (
                in_array($field['type'], ['image', 'file']) ||
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture')
            ) {
                $hasImage = true;
                break;
            }
        }

        return [
            'hasImage' => $hasImage
        ];
    }

    private function generateFormFields(array $entity): string
    {
        $fields = [];

        foreach ($entity['fields'] as $field) {
            $fieldCode = $this->generateFormField($field);
            if (!empty($fieldCode)) {
                $fields[] = $fieldCode;
            }
        }

        return implode("\n\n        ", $fields);
    }

    private function generateFormField(array $field): string
    {
        $fieldName = $field['name'];
        $fieldType = $field['type'];
        $isMultilang = $field['isMultilang'] ?? false;
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        // Cas spécial pour les champs de type "text"
        if ($fieldType === 'text') {
            $code = "\$builder->add('{$fieldName}', TranslateType::class, [";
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
            $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $fieldName)) . "', 'Modules.$ModuleName.Admin')";
            $code .= "\n        ]);";
            return $code;
        }

        // Traitement normal pour les autres types
        $formTypeClass = $this->getPrestaShopFormType($fieldType, $isMultilang);
        $constraints = $this->getFieldConstraints($field);
        $options = $this->getFieldOptions($field);

        // Générer le code du champ
        $code = "\$builder->add('{$fieldName}', {$formTypeClass}::class, [";
        $code .= "\n            'label' => \$this->trans('" . Str::title(str_replace('_', ' ', $fieldName)) . "', 'Modules.$ModuleName.Admin'),";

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

    private function getPrestaShopFormType(string $type, bool $isMultilang): string
    {
        if ($isMultilang) {
            return match ($type) {
                'text' => 'TranslateType',
                'string' => 'TranslatableType',
                default => 'TranslatableType'
            };
        }

        return match ($type) {
            'string' => 'TextType',
            'text' => 'FormattedTextareaType',
            'integer' => 'NumberType',
            'decimal' => 'MoneyType',
            'date' => 'DatePickerType',
            'boolean' => 'SwitchType',
            'enum' => 'ChoiceType',
            default => 'TextType'
        };
    }

    private function getFieldConstraints(array $field): array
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

    private function getFieldOptions(array $field): array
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

    private function generateImports(array $entity): string
    {
        $imports = [];
        $usedTypes = [];
        $hasMultilang = false;
        $hasImage = true;

        // Analyser les types utilisés dans l'entité
        foreach ($entity['fields'] as $field) {
            $fieldType = $field['type'];
            $isMultilang = $field['isMultilang'] ?? false;

            if ($isMultilang) {
                $hasMultilang = true;
            }

            // Vérifier si c'est un champ d'image
            if (
                in_array($fieldType, ['image', 'file']) ||
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture')
            ) {
                $hasImage = true;
            }

            $usedTypes[] = $fieldType;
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
                    $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslateType;';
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
            }
        }

        // Import pour les champs multilingues
        if ($hasMultilang) {
            $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslatableType;';
        }

        return $imports;
    }
}
