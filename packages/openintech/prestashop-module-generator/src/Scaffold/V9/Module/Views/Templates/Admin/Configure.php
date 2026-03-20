<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Views\Templates\Admin;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class Configure implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('tpl');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [];
        
        // Générer le fichier configure.tpl original
        if ($this->canGenerate()) {
            $stubs[] = $this->getStub();
        }
        
        // Générer les fichiers configuration.html.twig pour chaque contrôleur de configuration
        $configControllers = $this->getConfigControllers();
        foreach ($configControllers as $controller) {
            $stubs[] = $this->getConfigurationStub($controller);
            
            // Générer le fichier cover_upload_image.html.twig si le contrôleur a des champs image
            if ($this->hasImageFields($controller)) {
                $stubs[] = $this->getCoverUploadImageStub($controller);
            }
        }
        
        return $stubs;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath() . 'views/templates/admin/configure.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/views/templates/admin';
    }

    public function getName(): string
    {
        return 'configure';
    }

    public function getReplaces(): array
    {
        return [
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
    }

    public function getConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->config->getHasWelcomePage() && $this->hasControllerWithoutEntity();
    }

    /**
     * Génère un stub pour un contrôleur de configuration
     */
    private function getConfigurationStub(array $controller): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getConfigurationStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::lower($controller['name']));
        $stub->setExt('html.twig');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        
        return $stub;
    }

    /**
     * Génère un stub pour l'upload d'image de couverture
     */
    private function getCoverUploadImageStub(array $controller): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getCoverUploadImageStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::lower($controller['name']) . '_cover_upload_image');
        $stub->setExt('html.twig');
        $stub->setReplaces(array_merge($this->getReplaces(), [
            'controllerName' => Str::lower($controller['name']),
            'ControllerName' => Str::ucfirst($controller['name']),
        ]));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        
        return $stub;
    }

    /**
     * Récupère le chemin du stub configuration.html.twig
     */
    private function getConfigurationStubPath(): string
    {
        return $this->config->getStubPath() . 'views/templates/admin/configuration.html.twig.stub';
    }

    /**
     * Récupère le chemin du stub cover_upload_image.html
     */
    private function getCoverUploadImageStubPath(): string
    {
        return $this->config->getStubPath() . 'views/templates/admin/cover_upload_image.html.stub';
    }

    /**
     * Récupère les contrôleurs de configuration
     */
    private function getConfigControllers(): array
    {
        $controllers = $this->config->getAdminControllers();
        $configControllers = [];

        foreach ($controllers as $controller) {
            if (
                isset($controller['isConfigController']) &&
                $controller['isConfigController'] === true
            ) {
                $configControllers[] = $controller;
            }
        }

        return $configControllers;
    }

    /**
     * Vérifie s'il existe au moins un contrôleur admin qui n'est pas lié à une entité
     */
    private function hasControllerWithoutEntity(): bool
    {
        $controllers = $this->config->getAdminControllers();

        // Si aucun contrôleur, on génère le template de configuration
        if (empty($controllers)) {
            return true;
        }

        foreach ($controllers as $controller) {
            // Si le contrôleur n'est pas lié à une entité
            if (
                !isset($controller['linkedToEntity']) ||
                !$controller['linkedToEntity'] ||
                !isset($controller['entityId']) ||
                empty($controller['entityId'])
            ) {
                return true;
            }

            // Si le contrôleur est lié à une entité mais que l'entité n'existe pas
            if (
                isset($controller['linkedToEntity']) &&
                $controller['linkedToEntity'] &&
                isset($controller['entityId']) &&
                !empty($controller['entityId'])
            ) {

                $entity = $this->config->getEntityById($controller['entityId']);
                if (empty($entity) || !isset($entity['name'])) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Vérifie si un contrôleur a au moins un champ de type image
     */
    private function hasImageFields(array $controller): bool
    {
        if (!isset($controller['configFields']) || !is_array($controller['configFields'])) {
            return false;
        }

        foreach ($controller['configFields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'image') {
                return true;
            }
        }

        return false;
    }
}
