<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Form\DataHandler;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class FormDataHandler implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->query->getEntities();

        if (empty($entities)) {
            return $stubs;
        }

        foreach ($entities as $entity) {
            $stubs[] = $this->getFormDataHandlerStub($entity);
        }

        return $stubs;
    }

    public function getFormDataHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName(Str::ucfirst($entity['name']) . 'FormDataHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getFormDataHandlerReplaces($entity));
        $stub->setConditions($this->getFormDataHandlerConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Form/DataHandler/FormDataHandler.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Form/DataHandler';
    }

    private function getFormDataHandlerReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName
        ];
    }

    private function getFormDataHandlerConditions(array $entity): array
    {
        $hasImage = false;

        // Vérifier s'il y a des champs d'image
        foreach ($entity['fields'] as $field) {
            if (
                in_array($field['type'], ['image', 'file']) ||
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture') ||
                str_contains(strtolower($field['name']), 'cover')
            ) {
                $hasImage = true;
                break;
            }
        }

        return [
            'hasImage' => $hasImage
        ];
    }
}
