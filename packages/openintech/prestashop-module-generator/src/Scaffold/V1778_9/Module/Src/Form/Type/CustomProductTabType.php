<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Type;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductTabType implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getCustomProductTabTypeStub();
        }

        return $stubs;
    }

    public function getCustomProductTabTypeStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('CustomProductTabType');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Form/Type/CustomProductTabType.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Form/Type';
    }

    private function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'tabName' => $this->getTabName(),
            'fields' => $this->generateFormFields(),
            'imports' => $this->generateImports(),
        ];
    }

    private function getConditions(): array
    {
        return [
            'hasCustomProduct' => true,
            'hasImage' => $this->hasImageFields(),
        ];
    }

    /**
     * Génère les champs de formulaire pour les features avec pageType = "product"
     */
    private function generateFormFields(): string
    {
        $fields = [];
        $features = $this->getProductFeatures();
        
        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldCode = $this->generateFormField($field);
                if (!empty($fieldCode)) {
                    $fields[] = $fieldCode;
                }
            }
        }

        return implode("\n\n        ", $fields);
    }

    /**
     * Génère un champ de formulaire individuel
     */
    private function generateFormField(array $field): string
    {
        $fieldName = Str::camel($field['name']);
        $fieldType = $field['type'];
        $isLangField = isset($field['isLangField']) && $field['isLangField'];
        $isMultilang = $isLangField;
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        $isRichText = $field['isRichText'] ?? false;
        // Cas spécial pour les champs de type "text"
        if ($isMultilang && (($fieldType === 'text' && $isRichText) || $fieldType === 'html')) {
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
        $formTypeClass = $this->getPrestaShopFormType($fieldType, $isLangField, $isRichText);
        $constraints = $this->getFieldConstraints($field, $isRichText);
        $options = $this->getFieldOptions($field, $isRichText);
       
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

    private function getPrestaShopFormType(string $type, bool $isLangField, bool $isRichText = false): string
    {
        if ($isLangField) {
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
            'integer' => 'NumberType',
            'decimal' => 'MoneyType',
            'date' => 'DatePickerType',
            'boolean' => 'SwitchType',
            'enum' => 'ChoiceType',
            default => 'TextType'
        };
    }

    private function getFieldConstraints(array $field, bool $isRichText = false): array
    {
        $constraints = [];
        $type = $field['type'];

        // Contraintes de base selon le type
        switch ($type) {
            case 'integer':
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

        return $constraints;
    }

    private function getFieldOptions(array $field, bool $isRichText = false): array
    {
        $options = [];
        $type = $field['type'];
        $isLangField = isset($field['isLangField']) && $field['isLangField'];
        $isMultilang = $isLangField;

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
                }else{
                    $options['type'] = 'TextareaType::class';
                }
                break;
            case 'html':
                if ($isMultilang) {
                    $options['type'] = 'FormattedTextareaType::class';
                }
                break;

            case 'string':
                if ($isLangField) {
                    $options['type'] = 'TextType::class';
                }
                break;
        }

        // Options pour les champs multilingues
        if ($isLangField) {
            $options['locales'] = '$this->locales';
        }

        return $options;
    }

    /**
     * Génère les imports nécessaires basés sur les champs des features product
     */
    private function generateImports(): string
    {
        $imports = [];
        $usedTypes = [];
        $hasLangField = false;

        // Analyser les types utilisés dans les features product
        $features = $this->getProductFeatures();
        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldType = $field['type'];
                $isLangField = isset($field['isLangField']) && $field['isLangField'];

                if ($isLangField) {
                    $hasLangField = true;
                }

                $usedTypes[] = $fieldType;
            }
        }

        // Imports de base toujours nécessaires
        //$imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslatorAwareType;';

        // Imports pour les contraintes de validation
        $imports[] = 'use PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\NotBlank;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\PositiveOrZero;';
        $imports[] = 'use Symfony\Component\Validator\Constraints\Type;';

        // Imports selon les types utilisés
        $typeImports = $this->getTypeImports($usedTypes, $hasLangField);
        $imports = array_merge($imports, $typeImports);

        // Imports pour les images si nécessaire
        if ($this->hasImageFields()) {
            $imports[] = 'use PrestaShopBundle\Form\Admin\Type\CustomContentType;';
            $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\FileType;';
        }

        // Trier et dédupliquer les imports
        $imports = array_unique($imports);
        sort($imports);

        return implode("\n", $imports);
    }

    private function getTypeImports(array $usedTypes, bool $hasLangField): array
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
                    $imports[] = 'use Symfony\Component\Form\Extension\Core\Type\TextareaType;';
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
        if ($hasLangField) {
            $imports[] = 'use PrestaShopBundle\Form\Admin\Type\TranslatableType;';
        }

        return $imports;
    }

    /**
     * Récupère toutes les features avec pageType = "product"
     */
    private function getProductFeatures(): array
    {
        $features = $this->config->getFeatures();
        $productFeatures = [];

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                $productFeatures[] = $feature;
            }
        }

        return $productFeatures;
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a des champs d'image dans les features product
     */
    private function hasImageFields(): bool
    {
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                if (
                    in_array($field['type'], ['image', 'file']) ||
                    str_contains(strtolower($field['name']), 'image') ||
                    str_contains(strtolower($field['name']), 'photo') ||
                    str_contains(strtolower($field['name']), 'picture')
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Récupère le nom de la feature avec pageType = "product" pour le nom de l'onglet
     */
    private function getTabName(): string
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return $feature['name'] ?? 'Custom Product';
            }
        }

        return 'Custom Product';
    }

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
