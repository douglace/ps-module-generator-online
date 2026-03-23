<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Src\Entity;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductEntity implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            // Génération de l'entité principale (toujours)
            $stubs[] = $this->getCustomProductStub();

            // Génération de l'entité langue (uniquement si il y a des champs multilingues)
            if ($this->hasLangFields()) {
                $stubs[] = $this->getCustomProductLangStub();
            }
        }

        return $stubs;
    }

    public function getCustomProductStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getCustomProductStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('CustomProduct' . Str::ucfirst($this->config->getModuleName()));
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces();
        $replaces['properties'] = $this->generateProperties(false);
        $replaces['gettersAndSetters'] = $this->generateGettersAndSetters(false);

        $stub->setReplaces($replaces);
        $stub->setConditions([
            'hasCustomProduct' => true,
            'hasLang' => $this->hasLangFields(),
            'hasShop' => $this->hasMultistoreProductFeatures()
        ]);
        $stub->setCanGenerate($this->hasCustomProduct());

        return $stub;
    }

    public function getCustomProductLangStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getCustomProductLangStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('CustomProduct' . Str::ucfirst($this->config->getModuleName()) . 'Lang');
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces();
        $replaces['properties'] = $this->generateProperties(true);
        $replaces['gettersAndSetters'] = $this->generateGettersAndSetters(true);

        $stub->setReplaces($replaces);
        $stub->setConditions([
            'hasCustomProduct' => true,
            'hasShop' => $this->hasMultistoreProductFeatures()
        ]);
        $stub->setCanGenerate($this->hasCustomProduct() && $this->hasLangFields());

        return $stub;
    }

    private function getCustomProductStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Entity/CustomProduct.stub';
    }

    private function getCustomProductLangStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Entity/CustomProductLang.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Entity';
    }

    private function getBasicReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $moduleNameSnake = Str::snake($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'moduleNameSnake' => $moduleNameSnake,
        ];
    }

    /**
     * Génère les propriétés pour les champs des features avec pageType = "product"
     */
    private function generateProperties(bool $forLang): string
    {
        $properties = [];
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Pour le fichier d'entité principal, on exclut les champs multilingues
                // Pour le fichier d'entité langue, on inclut uniquement les champs multilingues
                $isFieldMultilang = isset($field['isLangField']) && $field['isLangField'];

                if ($forLang && !$isFieldMultilang) {
                    continue;
                }

                if (!$forLang && $isFieldMultilang) {
                    continue;
                }

                $properties[] = $this->generateProperty($field);
            }
        }

        return implode("\n\n    ", $properties);
    }

    /**
     * Génère une propriété individuelle
     */
    private function generateProperty(array $field): string
    {
        $name = Str::camel($field['name']);
        $columnName = Str::snake($field['name']);
        $type = $field['type'];

        $phpType = $this->mapTypeToPhpType($type);
        $ormType = $this->mapTypeToOrmType($type);

        return "/**
     * @var {$phpType}
     *
     * @ORM\Column(name=\"{$columnName}\", type=\"{$ormType}\")
     */
    private \${$name};";
    }

    /**
     * Génère les getters et setters
     */
    private function generateGettersAndSetters(bool $forLang): string
    {
        $methods = [];
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Pour le fichier d'entité principal, on exclut les champs multilingues
                // Pour le fichier d'entité langue, on inclut uniquement les champs multilingues
                $isFieldMultilang = isset($field['isLangField']) && $field['isLangField'];

                if ($forLang && !$isFieldMultilang) {
                    continue;
                }

                if (!$forLang && $isFieldMultilang) {
                    continue;
                }

                $methods[] = $this->generateGetter($field, $forLang);
                $methods[] = $this->generateSetter($field, $forLang);
            }
        }

        return implode("\n\n    ", $methods);
    }

    /**
     * Génère un getter
     */
    private function generateGetter(array $field, bool $forLang): string
    {
        $name = Str::camel($field['name']);
        $capitalizedName = Str::ucfirst(Str::camel($name));
        $phpType = $this->mapTypeToPhpType($field['type']);

        return "/**
     * @return {$phpType}
     */
    public function get{$capitalizedName}()
    {
        return \$this->{$name};
    }";
    }

    /**
     * Génère un setter
     */
    private function generateSetter(array $field, bool $forLang): string
    {
        $name = Str::camel($field['name']);
        $capitalizedName = Str::ucfirst(Str::camel($name));
        $phpType = $this->mapTypeToPhpType($field['type']);
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $returnType = 'CustomProduct' . $ModuleName . ($forLang ? 'Lang' : '');

        return "/**
     * @param {$phpType} \${$name}
     * @return {$returnType}
     */
    public function set{$capitalizedName}(\${$name})
    {
        \$this->{$name} = \${$name};
        return \$this;
    }";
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
     * Vérifie s'il y a au moins un champ multilingue dans les features product
     */
    private function hasLangFields(): bool
    {
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                if (isset($field['isLangField']) && $field['isLangField']) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a des features produit multiboutique
     */
    private function hasMultistoreProductFeatures(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product' && isset($feature['isMultistore']) && $feature['isMultistore']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mappe les types de champs vers les types PHP
     */
    private function mapTypeToPhpType(string $type): string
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

    /**
     * Mappe les types de champs vers les types ORM
     */
    private function mapTypeToOrmType(string $type): string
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

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
