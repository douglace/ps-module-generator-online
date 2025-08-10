<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Form\Provider;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class FormDataProvider implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        
        // Générer les EntityFormDataProvider pour les entités
        $entities = $this->query->getEntities();
        if (!empty($entities)) {
            foreach ($entities as $entity) {
                $stubs[] = $this->getFormDataProviderStub($entity);
            }
        }

        // Générer les ConfigurationFormDataProvider pour les contrôleurs de configuration
        $adminControllers = $this->query->getAdminControllers();
        if (!empty($adminControllers)) {
            foreach ($adminControllers as $controller) {
                // Générer uniquement pour les contrôleurs de configuration
                if (isset($controller['isConfigController']) && $controller['isConfigController']) {
                    $stubs[] = $this->getConfigurationFormDataProviderStub($controller);
                }
            }
        }

        return $stubs;
    }

    public function getFormDataProviderStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'FormDataProvider');
        $stub->setExt('php');
        $stub->setReplaces($this->getFormDataProviderReplaces($entity));
        $stub->setConditions($this->getFormDataProviderConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getConfigurationFormDataProviderStub(array $controller): Stub
    {
        $providerName = $this->getConfigurationFormDataName($controller);
        $stub = new Stub();
        $stub->setFrom($this->getConfigurationStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($providerName . 'FormDataProvider');
        $stub->setExt('php');
        $stub->setReplaces($this->getConfigurationFormDataProviderReplaces($controller));
        $stub->setConditions($this->getConfigurationFormDataProviderConditions($controller));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Form/Provider/FormDataProvider.stub';
    }

    private function getConfigurationStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Form/Provider/ConfigurationFormDataProvider.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Form/Provider';
    }

    private function getFormDataProviderReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        
        $assignFields = $this->generateAssignFields($entity);
        $replace =  [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'assignFields' => $assignFields
        ];
        $isMultilang = $this->isMultiLang($entity);
        if($isMultilang) {
            $replace['assignFieldsLang'] = $this->generateAssignFieldsLang($entity);
        }

        return $replace;
    }

    private function getConfigurationFormDataProviderReplaces(array $controller): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        
        // Calculer le nom de la classe ConfigurationFormData
        $configurationFormDataName = $this->getConfigurationFormDataName($controller);
        
        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'ProviderName' => Str::ucfirst($configurationFormDataName),
            'configurationFormDataName' => Str::camel($configurationFormDataName)
        ];
    }

    private function getConfigurationFormDataName(array $controller): string
    {
        // Extraire le nom sans "Admin" et "Controller" puis ajouter "FormData" 
        // Ex: AdminConfigurationController -> ConfigurationFormData
        $controllerName = $controller['name'];
        $configurationFormDataName = Str::replaceFirst('Admin', '', $controllerName);
        $configurationFormDataName = Str::replaceFirst('Controller', '', $configurationFormDataName);
        
        return $configurationFormDataName;
    }

    private function getFormDataProviderConditions(array $entity): array
    {

        return [
            'hasMultilang' => $this->isMultiLang($entity)
        ];
    }

    public function isMultiLang(array $entity) {
        $hasMultilang = false;

        // Vérifier s'il y a des champs multilingues
        foreach ($entity['fields'] as $field) {
            if ($field['isMultilang'] ?? false) {
                $hasMultilang = true;
                break;
            }
        }
        return $hasMultilang;
    }

    private function getConfigurationFormDataProviderConditions(array $controller): array
    {
        return [];
    }

    private function generateAssignFields(array $entity): string
    {
        $assignments = [];
        $entityName = Str::camel($entity['name']);

        foreach ($entity['fields'] as $field) {
            $isMultilang = $field['isMultilang'] ?? false;
            $isDate = $field['type'] === 'date';
            // Générer seulement les champs non-multilingues
            if (!$isMultilang) {
                $fieldName = $field['name'];
                $getterName = 'get' . Str::ucfirst(Str::camel($fieldName));

                if($isDate) {
                    $assignments[] = "\$data['{$fieldName}'] = \${$entityName}->{$getterName}();";
                    $assignments[] = "if(\$data['{$fieldName}'] instanceof \DateTime) {";
                    $assignments[] = "    \$data['{$fieldName}'] = \$data['{$fieldName}']->format('Y-m-d H:i:s');";
                    $assignments[] = "}";
                    $assignments[] = "else{";
                    $assignments[] = "    \$data['{$fieldName}'] = null;";
                    $assignments[] = "}";
                }else{
                    $assignments[] = "\$data['{$fieldName}'] = \${$entityName}->{$getterName}();";
                }
            }
        }

        return implode("\n        ", $assignments);
    }

    private function generateAssignFieldsLang(array $entity): string
    {
        $assignments = [];
        $entityName = Str::camel($entity['name']);
        $entityNameLang = $entityName . 'Lang';

        foreach ($entity['fields'] as $field) {
            $isMultilang = $field['isMultilang'] ?? false;

            // Générer seulement les champs multilingues
            if ($isMultilang) {
                $fieldName = $field['name'];
                $getterName = 'get' . Str::ucfirst(Str::camel($fieldName));

                $assignments[] = "\$data['{$fieldName}'][\${$entityNameLang}->getLang()->getId()] = \${$entityNameLang}->{$getterName}();";
            }
        }

        return implode("\n            ", $assignments);
    }
}
