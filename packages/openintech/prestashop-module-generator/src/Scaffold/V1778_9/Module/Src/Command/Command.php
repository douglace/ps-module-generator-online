<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\Command;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class Command implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->config->getEntities();

        if (empty($entities)) {
            return $stubs;
        }

        foreach ($entities as $entity) {
            // Commandes de base - toujours générées
            $stubs[] = $this->getAddCommandStub($entity);
            $stubs[] = $this->getEditCommandStub($entity);
            $stubs[] = $this->getDeleteCommandStub($entity);
            $stubs[] = $this->getBulkDeleteCommandStub($entity);
            $stubs[] = $this->getIdentifierCommandInterfaceStub($entity);
            $stubs[] = $this->getIdentifierCommandTraitStub($entity);

            // Commandes conditionnelles - uniquement si une propriété 'active' existe
            if ($this->hasActiveProperty($entity)) {
                $stubs[] = $this->getToggleCommandStub($entity);
                $stubs[] = $this->getBulkEnableCommandStub($entity);
                $stubs[] = $this->getBulkDisableCommandStub($entity);
            }

            // Commande de position - uniquement si une propriété 'position' existe
            if ($this->hasPositionProperty($entity)) {
                $stubs[] = $this->getUpdatePositionCommandStub($entity);
            }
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

    private function hasPositionProperty(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'position') {
                return true;
            }
        }
        return isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
    }

    public function getAddCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('AddCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Add' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getEditCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('EditCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Edit' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getDeleteCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('DeleteCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Delete' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkDeleteCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDeleteCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('BulkDelete' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getToggleCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ToggleCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Toggle' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkEnableCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkEnableCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('BulkEnable' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkDisableCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDisableCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('BulkDisable' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getIdentifierCommandInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('IdentifierCommandInterface.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName(Str::ucfirst($entity['name']) . 'IdentifierCommandInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getIdentifierCommandTraitStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('IdentifierCommandTrait.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName(Str::ucfirst($entity['name']) . 'IdentifierCommandTrait');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getUpdatePositionCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('UpdatePositionCommand.stub'));
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Update' . Str::ucfirst($entity['name']) . 'PositionCommand');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . 'src/Command/' . $stubName;
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src';
    }

    private function getBasicReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName
        ];
    }

    public function canGenerate(): bool
    {
        return !empty($this->config->getEntities());
    }
}
