<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Adapter;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class ImageAdapter implements ModuleSubInterface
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



    public function getStubs(): array
    {
        $stubs = [
            $this->getStub(),
        ];

        return $stubs;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Adapter/ImageThumbnailProvider.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Adapter';
    }

    public function getName(): string
    {
        return 'ImageThumbnailProvider';
    }

    public function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $moduleName = Str::lower($this->query->getModuleName());
        return [
            "AuthorName" => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->hasEntityWithMainImage();
    }

    /**
     * Vérifie s'il y a au moins une entité avec hasMainImage = true
     *
     * @return bool
     */
    private function hasEntityWithMainImage(): bool
    {
        $entities = $this->query->getEntities();

        foreach ($entities as $entity) {
            if (isset($entity['hasMainImage']) && $entity['hasMainImage'] === true) {
                return true;
            }
        }

        return false;
    }
}
