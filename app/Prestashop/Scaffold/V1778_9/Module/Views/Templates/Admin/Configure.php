<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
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
        return [
            $this->getStub(),
        ];
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/templates/admin/configure.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/views/templates/admin';
    }

    public function getName(): string
    {
        return 'configure';
    }

    public function getReplaces(): array
    {
        return [
            'moduleName' => Str::lower($this->query->getModuleName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->query->getModuleName()),
            'moduleNameSnakeCase' => Str::snake($this->query->getModuleName()),
            'authorName' => Str::lower($this->query->getAuthorName()),
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'authorNameCamelCase' => Str::camel($this->query->getAuthorName()),
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->hasControllerWithoutEntity();
    }

    /**
     * Vérifie s'il existe au moins un contrôleur admin qui n'est pas lié à une entité
     */
    private function hasControllerWithoutEntity(): bool
    {
        $controllers = $this->query->getAdminControllers();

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

                $entity = $this->query->getEntityById($controller['entityId']);
                if (empty($entity) || !isset($entity['name'])) {
                    return true;
                }
            }
        }

        return false;
    }
}
