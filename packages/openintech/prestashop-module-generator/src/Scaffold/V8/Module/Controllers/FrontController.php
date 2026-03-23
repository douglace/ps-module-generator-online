<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Controllers;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class FrontController implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Payment validation controller
        if ($this->isPaymentModule()) {
            $stubs[] = $this->getPaymentValidationStub();
        }

        $frontControllers = $this->config->getFrontControllers();

        if (empty($frontControllers)) {
            return $stubs;
        }

        foreach ($frontControllers as $controller) {
            if ($controller['linkedToEntity'] && !empty($controller['entityId'])) {
                $entity = $this->config->getEntityById($controller['entityId']);
                if ($entity) {
                    $stubs[] = $this->getEntityControllerStub($controller, $entity);
                    $stubs[] = $this->getEntityListControllerStub($controller, $entity);
                }
            } else {
                $stubs[] = $this->getBasicControllerStub($controller);
            }
        }

        return $stubs;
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

    private function getPaymentValidationStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('controllers/front/validation.stub'));
        $stub->setTo($this->getModulePath() . '/controllers/front');
        $stub->setName('validation');
        $stub->setExt('php');
        $stub->setReplaces([
            'moduleName' => Str::lower($this->config->getModuleName()),
            'ModuleName' => Str::ucfirst($this->config->getModuleName()),
            'AuthorName' => Str::ucfirst($this->config->getAuthorName()),
        ]);
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour un contrôleur lié à une entité (affichage d'une entité)
     */
    private function getEntityControllerStub(array $controller, array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('controllers/front/entity.stub'));
        $stub->setTo($this->getModulePath() . '/controllers/front');
        $stub->setName(Str::lower($entity['name']));
        $stub->setExt('php');
        $stub->setReplaces($this->getEntityControllerReplaces($controller, $entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour un contrôleur de liste d'entités
     */
    private function getEntityListControllerStub(array $controller, array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('controllers/front/entityList.stub'));
        $stub->setTo($this->getModulePath() . '/controllers/front');
        $stub->setName(Str::lower($entity['name']) . 's');
        $stub->setExt('php');
        $stub->setReplaces($this->getEntityControllerReplaces($controller, $entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour un contrôleur basique (non lié à une entité)
     */
    private function getBasicControllerStub(array $controller): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('controllers/front/controller.stub'));
        $stub->setTo($this->getModulePath() . '/controllers/front');
        $stub->setName(Str::lower($controller['name']));
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicControllerReplaces($controller));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Retourne les remplacements pour les contrôleurs liés à une entité
     */
    private function getEntityControllerReplaces(array $controller, array $entity): array
    {
        return [
            '{{ AuthorName }}' => Str::ucfirst($this->config->getAuthorName()),
            '{{ ModuleName }}' => Str::ucfirst($this->config->getModuleName()),
            '{{ EntityName }}' => Str::ucfirst($entity['name']),
            '{{ entityName }}' => Str::camel($entity['name']),
            '{{ entity_name }}' => Str::snake($entity['name']),
            '{{ moduleName }}' => Str::camel($this->config->getModuleName()),
        ];
    }

    /**
     * Retourne les remplacements pour les contrôleurs basiques
     */
    private function getBasicControllerReplaces(array $controller): array
    {
        return [
            '{{ ControllerName }}' => Str::ucfirst($controller['name']),
            '{{ controllerName }}' => Str::camel($controller['name']),
            '{{ ModuleName }}' => Str::ucfirst($this->config->getModuleName()),
            '{{ moduleName }}' => Str::camel($this->config->getModuleName()),
        ];
    }

    /**
     * Retourne le chemin vers le dossier des stubs
     */
    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . $stubName;
    }

    /**
     * Retourne le chemin du module
     */
    private function getModulePath(): string
    {
        return $this->config->getModulePath();
    }

    /**
     * Vérifie si la génération est possible
     */
    public function canGenerate(): bool
    {
        return $this->config->hasFrontControllers();
    }
}
