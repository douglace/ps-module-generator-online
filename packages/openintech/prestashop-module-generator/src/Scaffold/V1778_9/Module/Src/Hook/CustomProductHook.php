<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Hook;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CustomProductHook implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Générer seulement si hasCustomProduct est vrai
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getActionAfterUpdateProductFormHandlerStub();
            $stubs[] = $this->getActionGetProductPropertiesAfterStub();
            $stubs[] = $this->getActionProductFormBuilderModifierStub();
            $stubs[] = $this->getActionProductGridDefinitionModifierStub();
            $stubs[] = $this->getFilterProductContentStub();
        }

        return $stubs;
    }

    public function getActionAfterUpdateProductFormHandlerStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ActionAfterUpdateProductFormHandler.stub'));
        $stub->setTo($this->getModulePath() . '/src/Hook');
        $stub->setName('ActionAfterUpdateProductFormHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getAfterUpdateReplaces());
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getActionGetProductPropertiesAfterStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ActionGetProductPropertiesAfter.stub'));
        $stub->setTo($this->getModulePath() . '/src/Hook');
        $stub->setName('ActionGetProductPropertiesAfter');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces());
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getFilterProductContentStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('FilterProductContent.stub'));
        $stub->setTo($this->getModulePath() . '/src/Hook');
        $stub->setName('FilterProductContent');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces());
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getActionProductFormBuilderModifierStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ActionProductFormBuilderModifier.stub'));
        $stub->setTo($this->getModulePath() . '/src/Hook');
        $stub->setName('ActionProductFormBuilderModifier');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces());
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    public function getActionProductGridDefinitionModifierStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ActionProductGridDefinitionModifier.stub'));
        $stub->setTo($this->getModulePath() . '/src/Hook');
        $stub->setName('ActionProductGridDefinitionModifier');
        $stub->setExt('php');
        $stub->setReplaces($this->getGridModifierReplaces());
        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());
        return $stub;
    }

    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . 'src/Hook/' . $stubName;
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath();
    }

    private function getBasicReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $authorName = Str::lower($this->config->getAuthorName());
        $moduleName = Str::lower($this->config->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'authorName' => $authorName,
            'moduleName' => $moduleName,
        ];
    }

    private function getAfterUpdateReplaces(): array
    {
        $replaces = $this->getBasicReplaces();
        $replaces['assignData'] = $this->generateAssignData();
        return $replaces;
    }

    private function getGridModifierReplaces(): array
    {
        $replaces = $this->getBasicReplaces();
        $replaces['columns'] = $this->generateGridColumns();
        $replaces['filters'] = $this->generateGridFilters();
        return $replaces;
    }

    /**
     * Génère les assignations de données pour ActionAfterUpdateProductFormHandler
     */
    private function generateAssignData(): string
    {
        $assignments = [];
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                $fieldName = Str::camel($field['name']);
                $FieldName = Str::ucfirst($fieldName);

                // Déterminer le cast approprié selon le type et si c'est multilingue
                $castValue = $this->getCastValue($field, "\$data['{$fieldName}']");

                $assignments[] = "\$command->set{$FieldName}({$castValue} ?? null);";
            }
        }

        return implode("\n        ", $assignments);
    }

    /**
     * Retourne la valeur avec le cast approprié selon le type et si c'est multilingue
     */
    private function getCastValue(array $field, string $value): string
    {
        $type = $field['type'] ?? 'string';
        $isLangField = isset($field['isLangField']) && $field['isLangField'] === true;

        // Si c'est un champ multilingue, utiliser le cast array
        if ($isLangField) {
            return "!empty({$value}) ? (array){$value} : null";
        }

        // Sinon, utiliser le cast selon le type
        switch ($type) {
            case 'integer':
                return "!empty({$value}) ? (int){$value} : null";
            case 'decimal':
            case 'float':
                return "!empty({$value}) ? (float){$value} : null";
            case 'boolean':
                return "!empty({$value}) ? (bool){$value} : null";
            case 'string':
            default:
                return "!empty({$value}) ? (string){$value} : null";
        }
    }

    /**
     * Génère les colonnes pour la grille de produits
     */
    private function generateGridColumns(): string
    {
        $columns = [];
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Ne générer des colonnes que pour certains types de champs
                if (in_array($field['type'], ['string', 'integer', 'decimal', 'boolean'])) {
                    $fieldName = Str::snake($field['name']);
                    $fieldLabel = Str::title(str_replace('_', ' ', $field['name']));

                    $columnCode = "\$column{$fieldName} = (new DataColumn('{$fieldName}'))";
                    $columnCode .= "\n            ->setName(\$this->getModule()->getTranslator()->trans('{$fieldLabel}', [], 'Modules." . Str::ucfirst($this->config->getModuleName()) . ".Admin'))";
                    $columnCode .= "\n            ->setOptions([";
                    $columnCode .= "\n                'field' => '{$fieldName}',";
                    $columnCode .= "\n            ]);";
                    $columnCode .= "\n";
                    $columnCode .= "\n        // \$columns->addAfter(\"image\", \$column{$fieldName});";

                    $columns[] = $columnCode;
                }
            }
        }

        return implode("\n\n        ", $columns);
    }

    /**
     * Génère les filtres pour la grille de produits
     */
    private function generateGridFilters(): string
    {
        $filters = [];
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (!isset($feature['fields']) || !is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                // Ne générer des filtres que pour certains types de champs
                if (in_array($field['type'], ['string', 'integer', 'decimal'])) {
                    $fieldName = Str::snake($field['name']);
                    $fieldLabel = Str::title(str_replace('_', ' ', $field['name']));

                    $filterCode = "\$filter{$fieldName} = (new Filter('{$fieldName}', TextType::class))";
                    $filterCode .= "\n            ->setTypeOptions([";
                    $filterCode .= "\n                'required' => false,";
                    $filterCode .= "\n                'attr' => [";
                    $filterCode .= "\n                    'placeholder' => \$this->trans('{$fieldLabel}', [], 'Admin.Global'),";
                    $filterCode .= "\n                ],";
                    $filterCode .= "\n            ])";
                    $filterCode .= "\n            ->setAssociatedColumn('{$fieldName}');";
                    $filterCode .= "\n";
                    $filterCode .= "\n        // \$filters->add(\$filter{$fieldName});";

                    $filters[] = $filterCode;
                }
            }
        }

        return implode("\n\n        ", $filters);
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

    public function canGenerate(): bool
    {
        return $this->hasCustomProduct();
    }
}
