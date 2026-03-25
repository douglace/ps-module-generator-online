<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Config\Admin;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;

use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class AdminServices implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('yml');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getEntityStub(
        string $entityName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub();
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($entityName);
        $stub->setExt('yml');
        $stub->setReplaces($replaces);
        $stub->setConditions($conditions);
        $stub->setCanGenerate($canGenerate);
        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [
            $this->getStub(),
        ];


        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId']) || empty($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $moduleName = Str::lower($this->config->getModuleName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $entityName = Str::lower($entity['name']);
            $EntityName = Str::ucfirst($entity['name']);
            $authorName = $this->config->getAuthorName();
            $AuthorName = Str::ucfirst($authorName);

            // Déterminer les conditions en fonction des champs de l'entité
            $hasPosition = $this->entityHasField($entity, 'position') || $this->hasSortPosition($entity);
            $canActive = $this->entityHasField($entity, 'active');
            $useLang = $this->entityUsesLang($entity);
            
            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                    'AuthorName' => $AuthorName,
                ],
                [
                    'hasImage' => !empty($entity['hasMainImage']),
                    'notHasImage' => empty($entity['hasMainImage']),
                    'hasPosition' => $hasPosition,
                    'canActive' => $canActive,
                    'useLang' => $useLang,
                    'hasController' => true,
                ],
                true
            );

            // Repeater item type services
            foreach ($entity['fields'] ?? [] as $field) {
                if ($field['type'] === 'repeater') {
                    $childName = $EntityName . Str::ucfirst(Str::camel($field['name']));
                    $repeaterStub = new Stub();
                    $repeaterStub->setFrom($this->getRepeaterItemStubPath());
                    $repeaterStub->setTo($this->getModulePath());
                    $repeaterStub->setName($entityName . '_' . Str::lower(Str::snake($field['name'])));
                    $repeaterStub->setExt('yml');
                    $repeaterStub->setReplaces([
                        'moduleName' => $moduleName,
                        'ModuleName' => $ModuleName,
                        'AuthorName' => $AuthorName,
                        'repeaterName' => $entityName . '.' . Str::lower(Str::snake($field['name'])),
                        'RepeaterTypeName' => $childName,
                    ]);
                    $repeaterStub->setConditions([]);
                    $repeaterStub->setCanGenerate(true);
                    $stubs[] = $repeaterStub;
                }
            }
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath() . 'config/admin/services.stub';
    }

    public function getEntityStubPath(): string
    {
        return $this->config->getStubPath() . 'config/admin/entity.stub';
    }

    public function getRepeaterItemStubPath(): string
    {
        return $this->config->getStubPath() . 'config/admin/repeater_item.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/config/admin';
    }

    public function getName(): string
    {
        return 'services';
    }

    public function getEntityName(): string
    {
        return 'entity';
    }

    public function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $authorName = Str::lower($this->config->getAuthorName());
        $moduleName = Str::lower($this->config->getModuleName());

        return [
            "entities" => $this->buildEntities(),
            "configServiceControllers" => $this->buildConfigServices(),
            "customProductServices" => $this->buildCustomProductServices(),
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'authorName' => $authorName,
            'moduleName' => $moduleName,
        ];
    }

    public function getConditions(): array
    {
        return [
            'hasCustomProduct' => $this->hasCustomProduct(),
            'useCustomProductLang' => $this->hasCustomProductLang(),
        ];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->config->hasAdminController()
            || !empty($this->config->getEntities())
            || !empty($this->config->getFeatures());
    }

    private function buildEntities(): string
    {
        if (!$this->config->hasAdminController()) {
            return "";
        }

        $imports = [];
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId']) || empty($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $entityName = Str::lower($entity['name']);
            $imports[] = $entityName;

            // Ajouter les imports pour les repeater items
            foreach ($entity['fields'] ?? [] as $field) {
                if ($field['type'] === 'repeater') {
                    $repeaterName = $entityName . '_' . Str::lower(Str::snake($field['name']));
                    $imports[] = $repeaterName;
                }
            }
        }

        if (empty($imports)) {
            return "";
        }

        $result = "";
        foreach ($imports as $i => $name) {
            if ($i === 0) {
                $result .= "- { resource: ./{$name}.yml}";
            } else {
                $result .= "\n  - { resource: ./{$name}.yml }";
            }
        }

        return $result;
    }

    private function buildConfigServices(): string
    {
        if (!$this->config->hasAdminController()) {
            return "";
        }

        $services = "";
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            // Gérer uniquement les contrôleurs de configuration
            if (!isset($controller['isConfigController']) || !$controller['isConfigController']) {
                continue;
            }

            $moduleName = Str::lower($this->config->getModuleName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $AuthorName = Str::ucfirst($this->config->getAuthorName());
            $controllerName = Str::ucfirst($controller['name']);
            $controllerNameLower = Str::lower($controller['name']);
            $PrettyControllerName = Str::replace('Controller', '', Str::replace('Admin', '', $controllerName));
            $hasMultiShop = $this->hasMultiShop($controller['configFields']);
            // Ajouter un saut de ligne si ce n'est pas le premier service
            if (!empty($services)) {
                $services .= "\n\n";
            }

            // Service FormType
            $services .= "{$moduleName}.form.type.{$controllerNameLower}:\n";
            $services .= "    class: '{$AuthorName}\\Module\\{$ModuleName}\\Form\\Type\\{$PrettyControllerName}Type'\n";
            $services .= "    parent: 'form.type.translatable.aware'\n";
            $services .= "    public: true\n";
            $services .= "    tags:\n";
            $services .= "      - { name: form.type }\n\n";

            // Service FormDataProvider
            $services .= "  {$moduleName}.form.{$controllerNameLower}_form_data_provider:\n";
            $services .= "    class: '{$AuthorName}\\Module\\{$ModuleName}\\Form\\Provider\\{$PrettyControllerName}FormDataProvider'\n";
            $services .= "    arguments:\n";
            $services .= "      - '@{$moduleName}.form.{$controllerNameLower}_data_configuration'\n\n";

            // Service FormDataHandler
            $services .= "  {$moduleName}.form.{$controllerNameLower}_form_data_handler:\n";
            $services .= "    class: 'PrestaShop\\PrestaShop\\Core\\Form\\Handler'\n";
            $services .= "    arguments:\n";
            $services .= "      - '@form.factory'\n";
            $services .= "      - '@prestashop.core.hook.dispatcher'\n";
            $services .= "      - '@{$moduleName}.form.{$controllerNameLower}_form_data_provider'\n";
            $services .= "      - '{$AuthorName}\\Module\\{$ModuleName}\\Form\\Type\\{$PrettyControllerName}Type'\n";
            $services .= "      - '{$controllerName}'\n\n";

            // Service DataConfiguration
            $services .= "  {$moduleName}.form.{$controllerNameLower}_data_configuration:\n";
            $services .= "    class: {$AuthorName}\\Module\\{$ModuleName}\\Form\\Data\\{$PrettyControllerName}FormData\n";

            if($hasMultiShop) {
                $services .= "    arguments:\n";
                $services .= "      - '@prestashop.adapter.legacy.configuration'\n";
                $services .= "      - '@prestashop.adapter.shop.context'\n";
                $services .= "      - '@prestashop.adapter.multistore_feature'\n";
            } else {
                $services .= "    arguments:\n";
                $services .= "      - '@prestashop.adapter.legacy.configuration'\n";
            }
        }

        return $services;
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

    private function buildCustomProductServices(): string
    {
        if (!$this->hasCustomProduct()) {
            return "";
        }

        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $authorName = Str::lower($this->config->getAuthorName());
        $moduleName = Str::lower($this->config->getModuleName());
        $useLang = $this->hasCustomProductLang();

        $services = "";

        // ProductFormModifier service
        $services .= "{$AuthorName}\\Module\\{$ModuleName}\\Form\\Modifier\\ProductFormModifier:\n";
        $services .= "    autowire: true\n";
        $services .= "    class: {$AuthorName}\\Module\\{$ModuleName}\\Form\\Modifier\\ProductFormModifier\n";
        $services .= "    arguments:\n";
        $services .= "      \$formBuilderModifier: '@form.form_builder_modifier'\n";
        $services .= "      \$productRepository: '@{$authorName}.product.repository.{$moduleName}_product_custom'\n\n";

        // CustomProductTabType service
        $services .= "  {$AuthorName}\\Module\\{$ModuleName}\\Form\\Type\\CustomProductTabType:\n";
        $services .= "    class: {$AuthorName}\\Module\\{$ModuleName}\\Form\\Type\\CustomProductTabType\n";
        $services .= "    parent: 'form.type.translatable.aware'\n";
        $services .= "    public: true\n";
        $services .= "    arguments:\n";
        $services .= "      - '@=service(\"prestashop.adapter.data_provider.currency\").getDefaultCurrency()'\n";
        $services .= "    tags:\n";
        $services .= "      - { name: form.type }\n\n";

        // CommandHandler service
        $services .= "  {$authorName}.product.command_handler.bulk_{$moduleName}_save_handler:\n";
        $services .= "    class: {$AuthorName}\\Module\\{$ModuleName}\\Domain\\Custom\\Product\\CommandHandler\\CustomProductCommandHandler\n";
        $services .= "    arguments:\n";

        // Condition pour useLang
        if ($useLang) {
            $services .= "      - '@prestashop.core.admin.lang.repository'\n";
        }

        $services .= "      - '@{$authorName}.product.repository.{$moduleName}_product_custom'\n";
        $services .= "      - '@doctrine.orm.default_entity_manager'\n";
        $services .= "    tags:\n";
        $services .= "      - name: tactician.handler\n";
        $services .= "        command: {$AuthorName}\\Module\\{$ModuleName}\\Domain\\Custom\\Product\\Command\\CustomProductCommand";

        return $services;
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     *
     * @return bool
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
     * Vérifie s'il y a des champs multilingues dans les features avec pageType = "product"
     *
     * @return bool
     */
    private function hasCustomProductLang(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                if (isset($feature['fields']) && is_array($feature['fields'])) {
                    foreach ($feature['fields'] as $field) {
                        if (isset($field['isLangField']) && $field['isLangField'] === true) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Vérifie si une entité utilise des champs multilingues
     *
     * @param array $entity
     * @return bool
     */
    private function entityUsesLang(array $entity): bool
    {
        // Vérifier le flag global isMultilang de l'entité
        if (isset($entity['isMultilang']) && $entity['isMultilang'] === true) {
            return true;
        }

        // Vérifier si des champs spécifiques sont multilingues
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['isMultilang']) && $field['isMultilang'] === true) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si une entité contient un champ spécifique
     *
     * @param array $entity
     * @param string $fieldName
     * @return bool
     */
    private function entityHasField(array $entity, string $fieldName): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] === $fieldName) {
                return true;
            }
        }

        return false;
    }

    public function hasSortPosition(array $entity): bool
    {
        return isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
    }
}
