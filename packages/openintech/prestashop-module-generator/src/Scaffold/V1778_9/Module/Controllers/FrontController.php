<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Controllers;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class FrontController implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $frontControllers = $this->config->getFrontControllers();

        if (empty($frontControllers)) {
            return $stubs;
        }
        
        foreach ($frontControllers as $controller) {
            if ($controller['linkedToEntity'] && !empty($controller['entityId'])) {
                // Si le contrôleur est lié à une entité, générer entity.stub et entityList.stub
                $entity = $this->config->getEntityById($controller['entityId']);
                if ($entity) {
                    $stubs[] = $this->getEntityControllerStub($controller, $entity);
                    $stubs[] = $this->getEntityListControllerStub($controller, $entity);
                }
            } else {
                // Si le contrôleur n'est lié à aucune entité, générer controller.stub
                $stubs[] = $this->getBasicControllerStub($controller);
            }
        }

        return $stubs;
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
