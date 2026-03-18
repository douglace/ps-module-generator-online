<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Domain\Custom\Product;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductCommand implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getCustomProductCommandStub();
            $stubs[] = $this->getCustomProductCommandInterfaceStub();
        }

        return $stubs;
    }

    public function getCustomProductCommandStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CustomProductCommand.php'));
        $stub->setTo($this->getModulePath() . '/Domain/Custom/Product/Command');
        $stub->setName('CustomProductCommand');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions(['hasCustomProduct' => true, 'hasLang' => $this->hasLangFields()]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getCustomProductCommandInterfaceStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CustomProductCommandInterface.stub'));
        $stub->setTo($this->getModulePath() . '/Domain/Custom/Product/Command');
        $stub->setName('CustomProductCommandInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getInterfaceReplaces());
        $stub->setConditions(['hasCustomProduct' => true, 'hasLang' => $this->hasLangFields()]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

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

    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . 'src/Domain/Custom/Product/Command/' . $stubName;
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src';
    }

    private function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'properties' => $this->generateProperties(),
            'methods' => $this->generateMethods(),
        ];
    }

    private function getInterfaceReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'methods' => $this->generateInterfaceMethods(),
        ];
    }

    /**
     * Génère les propriétés pour tous les champs des features avec pageType = "product"
     */
    private function generateProperties(): string
    {
        $properties = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldName = Str::camel($field['name']);
                $phpType = $this->mapFieldType($field['type']);

                if (!empty($properties)) {
                    $properties .= "\n\n    ";
                }

                // Gestion des champs multilingues
                if (isset($field['isLangField']) && $field['isLangField']) {
                    $properties .= "/**\n     * @var {$phpType}[]\n     */\n    ";
                    $properties .= "private \${$fieldName};";
                } else {
                    $properties .= "/**\n     * @var {$phpType}\n     */\n    ";
                    $properties .= "private \${$fieldName};";
                }
            }
        }

        return $properties;
    }

    /**
     * Génère les méthodes getters et setters pour tous les champs des features avec pageType = "product"
     */
    private function generateMethods(): string
    {
        $methods = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);
                $phpType = $this->mapFieldType($field['type']);
                $isLangField = isset($field['isLangField']) && $field['isLangField'];

                if (!empty($methods)) {
                    $methods .= "\n\n    ";
                }

                // Getter
                if ($isLangField) {
                    $methods .= "/**\n     * @return {$phpType}[]\n     */\n    ";
                    $methods .= "public function get{$FieldName}(): array\n    {\n        return \$this->{$fieldName} ?? [];\n    }";
                } else {
                    $methods .= "/**\n     * @return {$phpType}\n     */\n    ";
                    $methods .= "public function get{$FieldName}(): {$phpType}\n    {\n        return \$this->{$fieldName};\n    }";
                }

                $methods .= "\n\n    ";

                // Setter
                if ($isLangField) {
                    $methods .= "/**\n     * @param {$phpType}[] \${$fieldName}\n     */\n    ";
                    $methods .= "public function set{$FieldName}(array \${$fieldName}): CustomProductCommandInterface\n    {\n        \$this->{$fieldName} = \${$fieldName};\n        return \$this;\n    }";
                } else {
                    $methods .= "/**\n     * @param {$phpType} \${$fieldName}\n     */\n    ";
                    $methods .= "public function set{$FieldName}({$phpType} \${$fieldName}): CustomProductCommandInterface\n    {\n        \$this->{$fieldName} = \${$fieldName};\n        return \$this;\n    }";
                }
            }
        }

        return $methods;
    }

    /**
     * Génère les signatures de méthodes pour l'interface
     */
    private function generateInterfaceMethods(): string
    {
        $methods = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);
                $phpType = $this->mapFieldType($field['type']);
                $isLangField = isset($field['isLangField']) && $field['isLangField'];

                if (!empty($methods)) {
                    $methods .= "\n\n    ";
                }

                // Getter signature
                if ($isLangField) {
                    $methods .= "/**\n     * @return {$phpType}[]\n     */\n    ";
                    $methods .= "public function get{$FieldName}(): array;";
                } else {
                    $methods .= "/**\n     * @return {$phpType}\n     */\n    ";
                    $methods .= "public function get{$FieldName}(): {$phpType};";
                }

                $methods .= "\n\n    ";

                // Setter signature
                if ($isLangField) {
                    $methods .= "/**\n     * @param {$phpType}[] \${$fieldName}\n     */\n    ";
                    $methods .= "public function set{$FieldName}(array \${$fieldName}): CustomProductCommandInterface;";
                } else {
                    $methods .= "/**\n     * @param {$phpType} \${$fieldName}\n     */\n    ";
                    $methods .= "public function set{$FieldName}({$phpType} \${$fieldName}): CustomProductCommandInterface;";
                }
            }
        }

        return $methods;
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
     * Mappe les types de champs vers les types PHP
     */
    private function mapFieldType(string $fieldType): string
    {
        switch ($fieldType) {
            case 'integer':
                return 'int';
            case 'decimal':
                return 'float';
            case 'date':
                return '\DateTime';
            case 'boolean':
                return 'bool';
            case 'text':
            case 'string':
            case 'enum':
            default:
                return 'string';
        }
    }

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
