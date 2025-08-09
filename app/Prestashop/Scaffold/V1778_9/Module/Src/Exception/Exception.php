<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Exception;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Exception implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->query->getEntities();

        if (!empty($entities)) {
            foreach ($entities as $entity) {
                // Exceptions de base
                $stubs[] = $this->getCannotAddExceptionStub($entity);
                $stubs[] = $this->getCannotDeleteExceptionStub($entity);
                $stubs[] = $this->getCannotUpdateExceptionStub($entity);
                $stubs[] = $this->getCannotUpdatePositionExceptionStub($entity);
                $stubs[] = $this->getInvalidIdExceptionStub($entity);
                $stubs[] = $this->getInvalidBulkIdExceptionStub($entity);

                // Exceptions conditionnelles
                if ($this->hasActiveProperty($entity)) {
                    $stubs[] = $this->getCannotToggleExceptionStub($entity);
                }

                // Exception d'image si l'entité possède des images
                if ($this->hasImageProperty($entity)) {
                    $stubs[] = $this->getCannotDeleteImageExceptionStub($entity);
                }
            }
        }

        // Exception pour Custom Product (si hasCustomProduct est vrai)
        if ($this->hasCustomProduct()) {
            $stubs[] = $this->getCannotSaveCustomProductFieldExceptionStub();
        }

        // Exception pour Configuration (si il existe au moins un contrôleur de configuration)
        if ($this->hasConfigurationController()) {
            $stubs[] = $this->getCannotUpdateConfigurationExceptionStub();
        }

        return $stubs;
    }

    private function hasActiveProperty(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'active') {
                return true;
            }
        }
        return false;
    }

    private function hasImageProperty(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (in_array($field['name'], ['image', 'image_url', 'thumbnail'])) {
                return true;
            }
        }
        return isset($entity['hasMainImage']) && $entity['hasMainImage'];
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->query->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a au moins un contrôleur avec isConfigController = true
     */
    private function hasConfigurationController(): bool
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
     * Créer un stub d'exception avec les paramètres communs
     */
    private function createExceptionStub(array $entity, string $exceptionType, string $nameSuffix = '', $exceptionFileName = ''): Stub
    {
        $exceptionFileName = !empty($exceptionFileName) ? $exceptionFileName : $exceptionType;
        $stub = new Stub();
        $stub->setFrom(base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Exception/' . $exceptionFileName . 'Exception.stub');
        $stub->setTo($this->getModulePath());

        $exceptionName = $exceptionType . Str::ucfirst($entity['name']) . $nameSuffix;
        $stub->setName($exceptionName);
        $stub->setExt('php');

        $stub->setReplaces([
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'EntityName' => Str::ucfirst($entity['name']),
        ]);

        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    /**
     * Créer un stub d'exception pour Custom Product
     */
    public function getCannotSaveCustomProductFieldExceptionStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom(base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Exception/CannotSaveCustomProductFieldException.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName('CannotSaveCustomProductFieldException');
        $stub->setExt('php');

        $stub->setReplaces([
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
        ]);

        $stub->setConditions(['hasCustomProduct' => true]);
        $stub->setCanGenerate($this->hasCustomProduct());

        return $stub;
    }

    /**
     * Créer un stub d'exception pour Configuration
     */
    public function getCannotUpdateConfigurationExceptionStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom(base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Exception/CannotUpdateConfigurationException.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName('CannotUpdateConfigurationException');
        $stub->setExt('php');

        $stub->setReplaces([
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
        ]);

        $stub->setConditions(['hasConfigurationController' => true]);
        $stub->setCanGenerate($this->hasConfigurationController());

        return $stub;
    }

    public function getCannotAddExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'CannotAdd', 'Exception');
    }

    public function getCannotDeleteExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'CannotDelete', 'Exception');
    }

    public function getCannotDeleteImageExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'CannotDeleteImage', 'Exception');
    }

    public function getCannotToggleExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'CannotToggle', 'Exception');
    }

    public function getCannotUpdateExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'CannotUpdate', 'Exception');
    }

    public function getCannotUpdatePositionExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub(
            $entity,
            'CannotUpdate',
            'PositionException',
            'CannotUpdatePosition'
        );
    }

    public function getInvalidIdExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'InvalidId', 'Exception');
    }

    public function getInvalidBulkIdExceptionStub(array $entity): Stub
    {
        return $this->createExceptionStub($entity, 'InvalidBulkId', 'Exception');
    }

    private function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Exception';
    }
}
