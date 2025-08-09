<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Uploader;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class CustomImageUploader implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Vérifier si au moins une entité a des champs d'image
        if ($this->hasImageFields()) {
            $stubs[] = $this->getCustomImageUploaderStub();
        }

        return $stubs;
    }

    public function getCustomImageUploaderStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('CustomImageUploader');
        $stub->setExt('php');
        $stub->setReplaces($this->getCustomImageUploaderReplaces());
        $stub->setConditions($this->getCustomImageUploaderConditions());
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Uploader/CustomImageUploader.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Uploader';
    }

    private function getCustomImageUploaderReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $moduleName = Str::lower($this->query->getModuleName());

        // Pour l'uploader, on peut utiliser une entité générique ou la première entité avec des images
        $entityWithImage = $this->getFirstEntityWithImage();
        $entityName = $entityWithImage ? Str::camel($entityWithImage['name']) : 'entity';

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'moduleName' => $moduleName,
            'entityName' => $entityName
        ];
    }

    private function getCustomImageUploaderConditions(): array
    {
        return [
            'hasImage' => $this->hasImageFields()
        ];
    }

    private function hasImageFields(): bool
    {
        $entities = $this->query->getEntities();

        foreach ($entities as $entity) {
            foreach ($entity['fields'] as $field) {
                if (
                    in_array($field['type'], ['image', 'file']) ||
                    str_contains(strtolower($field['name']), 'image') ||
                    str_contains(strtolower($field['name']), 'photo') ||
                    str_contains(strtolower($field['name']), 'picture') ||
                    str_contains(strtolower($field['name']), 'cover')
                ) {
                    return true;
                }elseif(isset($entity['hasMainImage']) && $entity['hasMainImage']) {
                    return true;
                }
            }
        }

        return true;
    }

   

    private function getFirstEntityWithImage(): ?array
    {
        $entities = $this->query->getEntities();

        foreach ($entities as $entity) {
            foreach ($entity['fields'] as $field) {
                if (
                    in_array($field['type'], ['image', 'file']) ||
                    str_contains(strtolower($field['name']), 'image') ||
                    str_contains(strtolower($field['name']), 'photo') ||
                    str_contains(strtolower($field['name']), 'picture') ||
                    str_contains(strtolower($field['name']), 'cover')
                ) {
                    return $entity;
                }elseif(isset($entity['hasMainImage']) && $entity['hasMainImage']) {
                    return $entity;
                }
            }
        }

        return null;
    }
}
