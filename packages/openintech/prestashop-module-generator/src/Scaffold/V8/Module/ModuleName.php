<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class ModuleName implements ModuleSubInterface
{
    use ModuleTrait;


    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getComposerStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getComposerStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('composer');
        $stub->setExt('json');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getReadmeStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getReadmeStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('README');
        $stub->setExt('md');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getStubs(): array
    {
        return [
            $this->getStub(),
            $this->getComposerStub(),
            $this->getReadmeStub(),
        ];
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath() . 'modulename.stub';
    }

    public function getComposerStubPath(): string
    {
        return $this->config->getStubPath() . 'composer.stub';
    }

    public function getReadmeStubPath(): string
    {
        return $this->config->getStubPath() . 'readme.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath();
    }

    public function getName(): string
    {
        return $this->config->getModuleName();
    }

    public function getReplaces(): array
    {
        $replaces = [
            'moduleName' => Str::lower($this->config->getModuleName()),
            'ModuleName' => Str::ucfirst($this->config->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->config->getModuleName()),
            'moduleNameSnakeCase' => Str::snake($this->config->getModuleName()),
            'authorName' => Str::lower($this->config->getAuthorName()),
            'AuthorName' => Str::ucfirst($this->config->getAuthorName()),
            'authorNameCamelCase' => Str::camel($this->config->getAuthorName()),
            'displayName' => $this->config->getDisplayName(),
            'description' => $this->config->getDescription(),
        ];

        // Ajouter entity_name si un contrôleur avec entité existe
        

        if ($this->hasControllerConfig()) {
            $replaces['controllerNameLower'] = Str::lower($this->getFirstControllerConfigNameFromController());
        }elseif ($this->hasControllerWithEntity()) {
            $entityName = $this->getFirstEntityNameFromController();
            $replaces['entity_name'] = Str::snake($entityName);
        }

        return $replaces;
    }

    public function getConditions(): array
    {
        $hasControllerWithEntity = $this->hasControllerWithEntity();
        $hasControllerConfig = $this->hasControllerConfig();
        $hasWelcomePage = $this->config->getHasWelcomePage();
        $isPayment = $this->isPaymentModule();
        $isCarrier = $this->isCarrierModule();

        return [
            'hasControllerWithEntity' => !$hasControllerConfig && $hasControllerWithEntity,
            'hasNotController' => !$hasControllerConfig && !$hasControllerWithEntity && $hasWelcomePage,
            'hasControllerConfig' => $hasControllerConfig,
            'hasGetContent' => $hasControllerConfig || $hasControllerWithEntity || $hasWelcomePage,
            'hasHooks' => $this->config->hasHooks() || $this->config->hasFeatures(),
            'isPayment' => $isPayment,
            'notIsPayment' => !$isPayment,
            'isCarrier' => $isCarrier,
            'notIsPaymentOrCarrier' => !$isPayment && !$isCarrier,
        ];
    }

    private function isPaymentModule(): bool
    {
        $hooks = $this->config->getHooks();
        foreach ($hooks as $hook) {
            $name = strtolower($hook['name'] ?? '');
            if (str_contains($name, 'payment') || str_contains($name, 'validateorder')) {
                return true;
            }
        }
        return false;
    }

    private function isCarrierModule(): bool
    {
        $hooks = $this->config->getHooks();
        foreach ($hooks as $hook) {
            $name = strtolower($hook['name'] ?? '');
            if (str_contains($name, 'carrier') || str_contains($name, 'shipping')) {
                return true;
            }
        }
        $desc = strtolower($this->config->getDescription());
        $moduleName = strtolower($this->config->getModuleName());
        return str_contains($desc, 'carrier') || str_contains($desc, 'shipping') || str_contains($moduleName, 'carrier');
    }

    public function canGenerate(): bool
    {
        return true;
    }

    /**
     * Vérifie s'il existe au moins un contrôleur admin lié à une entité
     */
    private function hasControllerWithEntity(): bool
    {
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (
                isset($controller['linkedToEntity']) &&
                $controller['linkedToEntity'] &&
                isset($controller['entityId']) &&
                !empty($controller['entityId'])
            ) {

                // Vérifier que l'entité existe
                $entity = $this->config->getEntityById($controller['entityId']);
                if (!empty($entity) && isset($entity['name'])) {
                    return true;
                }
            }
        }

        return false;
    }

    public function hasControllerConfig(): bool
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
     * Récupère le nom de la première entité liée à un contrôleur admin
     */
    private function getFirstEntityNameFromController(): string
    {
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (
                isset($controller['linkedToEntity']) &&
                $controller['linkedToEntity'] &&
                isset($controller['entityId']) &&
                !empty($controller['entityId'])
            ) {

                $entity = $this->config->getEntityById($controller['entityId']);
                if (!empty($entity) && isset($entity['name'])) {
                    return $entity['name'];
                }
            }
        }

        return '';
    }

    private function getFirstControllerConfigNameFromController(): string
    {
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (
                isset($controller['isConfigController']) &&
                $controller['isConfigController']
            ) {

                return $controller['name'];
            }
        }

        return '';
    }

    
}
