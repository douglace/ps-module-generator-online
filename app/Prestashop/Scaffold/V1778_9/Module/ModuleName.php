<?php

namespace App\Prestashop\Scaffold\V1778_9\Module;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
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
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/modulename.stub';
    }

    public function getComposerStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/composer.stub';
    }

    public function getReadmeStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/readme.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName();
    }

    public function getName(): string
    {
        return $this->query->getModuleName();
    }

    public function getReplaces(): array
    {
        $replaces = [
            'moduleName' => Str::lower($this->query->getModuleName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->query->getModuleName()),
            'moduleNameSnakeCase' => Str::snake($this->query->getModuleName()),
            'authorName' => Str::lower($this->query->getAuthorName()),
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'authorNameCamelCase' => Str::camel($this->query->getAuthorName()),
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
        return [
            'hasControllerWithEntity' => !$hasControllerConfig && $hasControllerWithEntity,
            'hasNotController' => !$hasControllerConfig && !$hasControllerWithEntity,  
            'hasControllerConfig' => $hasControllerConfig,
            'hasHooks' => $this->query->hasHooks() || $this->query->hasFeatures(),
        ];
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
        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            if (
                isset($controller['linkedToEntity']) &&
                $controller['linkedToEntity'] &&
                isset($controller['entityId']) &&
                !empty($controller['entityId'])
            ) {

                // Vérifier que l'entité existe
                $entity = $this->query->getEntityById($controller['entityId']);
                if (!empty($entity) && isset($entity['name'])) {
                    return true;
                }
            }
        }

        return false;
    }

    public function hasControllerConfig(): bool
    {
        $controllers = $this->query->getAdminControllers();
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
        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            if (
                isset($controller['linkedToEntity']) &&
                $controller['linkedToEntity'] &&
                isset($controller['entityId']) &&
                !empty($controller['entityId'])
            ) {

                $entity = $this->query->getEntityById($controller['entityId']);
                if (!empty($entity) && isset($entity['name'])) {
                    return $entity['name'];
                }
            }
        }

        return '';
    }

    private function getFirstControllerConfigNameFromController(): string
    {
        $controllers = $this->query->getAdminControllers();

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
