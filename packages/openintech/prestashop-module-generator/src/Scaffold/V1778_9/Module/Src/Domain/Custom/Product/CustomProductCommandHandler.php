<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Domain\Custom\Product;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductCommandHandler implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getCustomProductCommandHandlerStub();
            $stubs[] = $this->getCustomProductCommandHandlerInterfaceStub();
        }

        return $stubs;
    }

    public function getCustomProductCommandHandlerStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CustomProductCommandHandler.stub'));
        $stub->setTo($this->getModulePath() . '/Domain/Custom/Product/CommandHandler');
        $stub->setName('CustomProductCommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions([
            'hasCustomProduct' => true,
            'hasShop' => $this->hasMultistoreProductFeatures(),
            'hasLang' => $this->hasMultilingualFields(),
        ]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getCustomProductCommandHandlerInterfaceStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CustomProductCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath() . '/Domain/Custom/Product/CommandHandler');
        $stub->setName('CustomProductCommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getInterfaceReplaces());
        $stub->setConditions(['hasCustomProduct' => true, 'hasLang' => $this->hasMultilingualFields()]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . 'src/Domain/Custom/Product/CommandHandler/' . $stubName;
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
            'fieldSets' => $this->generateFieldSets(),
            'buildLang' => $this->generateBuildLang(),
        ];
    }

    private function getInterfaceReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
        ];
    }

    /**
     * Génère les appels de setters pour les champs normaux (non-multilingues) 
     * des features avec pageType = "product"
     */
    private function generateFieldSets(): string
    {
        $fieldSets = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Ne traiter que les champs non-multilingues
                if (isset($field['isLangField']) && $field['isLangField'] === true) {
                    continue;
                }

                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);

                if (!empty($fieldSets)) {
                    $fieldSets .= "\n            ";
                }

                $fieldSets .= "\$entity->set{$FieldName}(\$command->get{$FieldName}());";
            }
        }

        return $fieldSets;
    }

    /**
     * Génère les appels de setters pour les champs multilingues 
     * des features avec pageType = "product"
     */
    private function generateBuildLang(): string
    {
        $buildLang = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Ne traiter que les champs multilingues
                if (!isset($field['isLangField']) || $field['isLangField'] !== true) {
                    continue;
                }

                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);

                if (!empty($buildLang)) {
                    $buildLang .= "\n                ";
                }

                $buildLang .= "\$customProductLang->set{$FieldName}(\$command->get{$FieldName}()[\$language->getId()] ?? '');";
            }
        }

        return $buildLang;
    }

    /**
     * Vérifie s'il y a des champs multilingues dans les features avec pageType = "product"
     */
    private function hasMultilingualFields(): bool
    {
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                if (isset($field['isLangField']) && $field['isLangField'] === true) {
                    return true;
                }
            }
        }

        return false;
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

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
