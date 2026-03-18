<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Adapter;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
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
        return $this->config->getStubPath() . 'src/Adapter/ImageThumbnailProvider.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Adapter';
    }

    public function getName(): string
    {
        return 'ImageThumbnailProvider';
    }

    public function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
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
        $entities = $this->config->getEntities();

        foreach ($entities as $entity) {
            if (isset($entity['hasMainImage']) && $entity['hasMainImage'] === true) {
                return true;
            }
        }

        return false;
    }
}
