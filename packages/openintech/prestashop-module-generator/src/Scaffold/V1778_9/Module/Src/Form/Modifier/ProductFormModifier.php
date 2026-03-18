<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Form\Modifier;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class ProductFormModifier implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getProductFormModifierStub();
        }

        return $stubs;
    }

    public function getProductFormModifierStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('ProductFormModifier');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions([
            'hasCustomProduct' => true,
            'hasShop' => $this->hasMultistoreProductFeatures()
        ]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Form/Modifier/ProductFormModifier.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Form/Modifier';
    }

    private function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'buildData' => $this->generateBuildData(),
        ];
    }

    /**
     * Génère les assignations de données pour le formatData()
     */
    private function generateBuildData(): string
    {
        $buildData = "";
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);
                $isLangField = isset($field['isLangField']) && $field['isLangField'] === true;

                if (!empty($buildData)) {
                    $buildData .= "\n        ";
                }

                if ($isLangField) {
                    // Pour les champs multilingues, on récupère depuis les entités de langue
                    $buildData .= "// Champ multilingue : {$fieldName}";
                    $buildData .= "\n        ";
                    $buildData .= "foreach (\$entity->getCustomProductLangs() as \$langEntity) {";
                    $buildData .= "\n            ";
                    $buildData .= "\$newData['{$fieldName}'][\$langEntity->getLang()->getId()] = \$langEntity->get{$FieldName}();";
                    $buildData .= "\n        ";
                    $buildData .= "}";
                } else {
                    // Pour les champs normaux, on récupère directement depuis l'entité principale
                    $buildData .= "\$newData['{$fieldName}'] = \$entity->get{$FieldName}();";
                }
            }
        }

        return $buildData;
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
