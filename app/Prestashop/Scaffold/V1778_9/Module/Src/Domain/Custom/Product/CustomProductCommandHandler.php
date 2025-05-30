<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Domain\Custom\Product;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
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
        $stub->setConditions(['hasCustomProduct' => true]);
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
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(string $stubName): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Domain/Custom/Product/CommandHandler/' . $stubName;
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src';
    }

    private function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'fieldSets' => $this->generateFieldSets(),
        ];
    }

    private function getInterfaceReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
        ];
    }

    /**
     * Génère les appels de setters pour tous les champs des features avec pageType = "product"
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
     * Récupère toutes les features avec pageType = "product"
     */
    private function getProductFeatures(): array
    {
        $features = $this->query->getFeatures();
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
        $features = $this->query->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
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
