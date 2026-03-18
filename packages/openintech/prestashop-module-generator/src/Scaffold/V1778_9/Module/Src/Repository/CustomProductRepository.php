<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Repository;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductRepository implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getCustomProductRepositoryStub();
        }

        return $stubs;
    }

    public function getCustomProductRepositoryStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('CustomProductRepository');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Repository/CustomProductRepository.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Repository';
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
        ];
    }

    private function getConditions(): array
    {
        return [
            'hasCustomProduct' => true,
            'hasLang' => $this->hasLangFields(),
        ];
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
     * Vérifie s'il y a des champs multilingues dans les features produit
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

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
