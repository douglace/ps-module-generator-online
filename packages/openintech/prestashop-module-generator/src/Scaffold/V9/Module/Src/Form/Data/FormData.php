<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\Form\Data;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

class FormData implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());

        return $stub;
    }

    public function getConfigurationFormDataStub(
        string $controllerName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub;
        $stub->setFrom($this->getConfigurationFormDataStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($controllerName.'FormData');
        $stub->setExt('php');
        $stub->setReplaces($replaces);
        $stub->setConditions($conditions);
        $stub->setCanGenerate($canGenerate);

        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [];

        $controllers = $this->config->getAdminControllers();
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::upper($this->config->getModuleName());

        foreach ($controllers as $controller) {
            // Générer uniquement pour les contrôleurs de configuration
            if (! isset($controller['isConfigController']) || ! $controller['isConfigController']) {
                continue;
            }

            $configurationFormDataName = Str::ucfirst(
                Str::replaceFirst(
                    'Admin',
                    '',
                    Str::replaceFirst('Controller', '', $controller['name'])
                )
            );
            $controllerNameUpper = Str::upper($controller['name']);
            $configFields = $controller['configFields'] ?? [];
            $hasMultiShop = $this->hasMultiShop($configFields);

            $stubs[] = $this->getConfigurationFormDataStub(
                $configurationFormDataName,
                [
                    'AuthorName' => $AuthorName,
                    'ModuleName' => $ModuleName,
                    'InterfaceName' => $hasMultiShop ? 'AbstractMultistoreConfiguration' : 'DataConfigurationInterface',
                    'implements' => $hasMultiShop ? 'extends' : 'implements',
                    'ConfigurationFormDataName' => $configurationFormDataName,
                    'fieldsConstants' => $this->generateFieldsConstants($moduleName, Str::upper($configurationFormDataName), $configFields),
                    'fieldsGetConfiguration' => $this->generateFieldsGetConfiguration($moduleName, Str::upper($configurationFormDataName), $configFields),
                    'fieldsUpdateConfiguration' => $this->generateFieldsUpdateConfiguration($moduleName, Str::upper($configurationFormDataName), $configFields),
                ],
                [
                    'hasImageUploader' => $this->hasImageUploader($configFields),
                    'hasMultiShop' => $hasMultiShop,
                    'hasNotMultiShop' => ! $hasMultiShop,
                ],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath().'src/Form/Data/FormData.stub';
    }

    public function getConfigurationFormDataStubPath(): string
    {
        return $this->config->getStubPath().'src/Form/Data/ConfigurationFormData.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath().'/src/Form/Data';
    }

    public function getName(): string
    {
        return 'FormData';
    }

    public function getReplaces(): array
    {
        return [];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->hasConfigurationControllers();
    }

    /**
     * Vérifie s'il y a au moins un contrôleur de configuration
     */
    private function hasConfigurationControllers(): bool
    {
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (isset($controller['isConfigController']) && $controller['isConfigController']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a au moins un champ de type image
     */
    private function hasImageUploader(array $configFields): bool
    {
        foreach ($configFields as $field) {
            if (isset($field['type']) && $field['type'] === 'image') {
                return true;
            }
        }

        return isset($entity['hasMainImage']) && $entity['hasMainImage'];
    }

    private function hasMultiShop(array $configFields): bool
    {
        foreach ($configFields as $field) {
            if (isset($field['isMultistore']) && $field['isMultistore']) {
                return true;
            }
        }

        return false;
    }

    private function hasMultiLang(array $configFields): bool
    {
        foreach ($configFields as $field) {
            if (isset($field['isMultilang']) && $field['isMultilang']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Génère les constantes pour les champs de configuration
     */
    private function generateFieldsConstants(string $moduleName, string $controllerName, array $configFields): string
    {
        $constants = '';

        foreach ($configFields as $field) {
            $fieldName = Str::upper($field['name']);
            $constantName = "{$moduleName}_{$controllerName}_{$fieldName}";

            $constants .= "    public const {$constantName} = '{$constantName}';\n";
        }

        return rtrim($constants);
    }

    /**
     * Génère le code pour récupérer la configuration
     */
    private function generateFieldsGetConfiguration(string $moduleName, string $controllerName, array $configFields): string
    {
        $getConfiguration = '';

        foreach ($configFields as $field) {
            $fieldName = Str::upper($field['name']);
            $fieldNameCamel = Str::camel($field['name']);
            $constantName = "{$moduleName}_{$controllerName}_{$fieldName}";

            if ($field['type'] === 'image') {
                continue;
            }

            if ($field['type'] === 'boolean') {
                // Boolean fields: always include, cast to bool to handle 0/false properly
                if (isset($field['isMultistore']) && $field['isMultistore']) {
                    $getConfiguration .= "\n        \$return[static::{$constantName}] = (bool) \$this->configuration->get(static::{$constantName}, null, \$shopConstraint);\n";
                } else {
                    $getConfiguration .= "\n        \$return[static::{$constantName}] = (bool) \$this->configuration->get(static::{$constantName});\n";
                }

                continue;
            }

            if (isset($field['isMultistore']) && $field['isMultistore']) {
                $getConfiguration .= "\n        if (\${$fieldNameCamel} = \$this->configuration->get(static::{$constantName}, null, \$shopConstraint)) {\n";
            } else {
                $getConfiguration .= "\n        if (\${$fieldNameCamel} = \$this->configuration->get(static::{$constantName})) {\n";
            }
            $getConfiguration .= "            \$return[static::{$constantName}] = \${$fieldNameCamel};\n";
            $getConfiguration .= '        }';
            $getConfiguration .= "\n";
        }

        return $getConfiguration;
    }

    /**
     * Génère le code pour mettre à jour la configuration
     */
    private function generateFieldsUpdateConfiguration(string $moduleName, string $controllerName, array $configFields): string
    {
        $updateConfiguration = '';
        $hasMultiShop = $this->hasMultiShop($configFields);
        $hasMultiLang = $this->hasMultiLang($configFields);

        foreach ($configFields as $field) {
            $fieldName = Str::upper($field['name']);
            $constantName = "{$moduleName}_{$controllerName}_{$fieldName}";

            if ($field['type'] == 'image') {
                $updateConfiguration .= "\n       \$destination =  static::{$constantName};";
                if ($field['isMultistore']) {
                    $updateConfiguration .= "\n       \$destination =  \$destination . '_shop_' . \$shopConstraint->getShopId()->getValue();";
                }
                if ($field['isMultilang']) {
                    $updateConfiguration .= "\n       \$destination =  \$destination . '_lang_' . \Context::getContext()->language->id;";
                }
                $updateConfiguration .= "\n";
                $updateConfiguration .= "\n       \$this->uploadImage(\$configuration[static::{$constantName}], \$destination);";

                continue;
            }

            if ($field['type'] == 'boolean') {
                if (isset($field['isMultistore']) && $field['isMultistore']) {
                    $updateConfiguration .= "\n       \$this->updateConfigurationValue(static::{$constantName}, static::{$constantName}, \$configuration, \$shopConstraint);";
                } else {
                    $updateConfiguration .= "\n       \$this->configuration->set(static::{$constantName}, (int) \$configuration[static::{$constantName}]);";
                }

                continue;
            }

            if ($field['type'] == 'html') {
                if (isset($field['isMultistore']) && $field['isMultistore']) {
                    $updateConfiguration .= "\n       \$this->updateConfigurationValue(static::{$constantName}, static::{$constantName}, \$configuration, \$shopConstraint, ['html' => true]);";
                } else {
                    $updateConfiguration .= "\n       \$this->configuration->set(static::{$constantName}, \$configuration[static::{$constantName}], null, ['html' => true]);";
                }

                continue;
            }

            if (isset($field['isMultistore']) && $field['isMultistore']) {
                $updateConfiguration .= "\n       \$this->updateConfigurationValue(static::{$constantName}, static::{$constantName}, \$configuration, \$shopConstraint);";
            } else {
                $updateConfiguration .= "\n       \$this->configuration->set(static::{$constantName}, \$configuration[static::{$constantName}]);";
            }
        }

        return $updateConfiguration;
    }
}
