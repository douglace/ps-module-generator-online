<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src\CommandHandler;

use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CommandHandler implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->config->getEntities();

        foreach ($entities as $entity) {
            // Add command handlers
            $stubs[] = $this->getAddCommandHandlerStub($entity);
            $stubs[] = $this->getAddCommandHandlerInterfaceStub($entity);

            // Edit command handlers
            $stubs[] = $this->getEditCommandHandlerStub($entity);
            $stubs[] = $this->getEditCommandHandlerInterfaceStub($entity);

            // Delete command handlers
            $stubs[] = $this->getDeleteCommandHandlerStub($entity);
            $stubs[] = $this->getDeleteCommandHandlerInterfaceStub($entity);

            // Conditionally add Toggle command handlers if 'active' field exists
            $hasActiveField = false;
            foreach ($entity['fields'] as $field) {
                if ($field['name'] === 'active') {
                    $hasActiveField = true;
                    break;
                }
            }

            if ($hasActiveField) {
                $stubs[] = $this->getToggleCommandHandlerStub($entity);
                $stubs[] = $this->getToggleCommandHandlerInterfaceStub($entity);
                $stubs[] = $this->getBulkEnableCommandHandlerStub($entity);
                $stubs[] = $this->getBulkEnableCommandHandlerInterfaceStub($entity);
                $stubs[] = $this->getBulkDisableCommandHandlerStub($entity);
                $stubs[] = $this->getBulkDisableCommandHandlerInterfaceStub($entity);
            }

            // Conditionally add Update Position command handlers if 'position' field exists
            if ($this->hasPositionProperty($entity)) {
                $stubs[] = $this->getUpdatePositionCommandHandlerStub($entity);
                $stubs[] = $this->getUpdatePositionCommandHandlerInterfaceStub($entity);
            }

            // Bulk delete command handlers
            $stubs[] = $this->getBulkDeleteCommandHandlerStub($entity);
            $stubs[] = $this->getBulkDeleteCommandHandlerInterfaceStub($entity);
        }

        return $stubs;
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

    // Add Command Handler

    public function getAddCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('AddCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Add' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getAddCommandHandlerReplaces($entity));
        $stub->setConditions([
            'useLang' => isset($entity['isMultilang']) && $entity['isMultilang']
        ]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getAddCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('AddCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Add' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'Add'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Edit Command Handler

    public function getEditCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('EditCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Edit' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getEditCommandHandlerReplaces($entity));
        $stub->setConditions([
            'useLang' => isset($entity['isMultilang']) && $entity['isMultilang']
        ]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getEditCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('EditCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Edit' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'Edit'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Delete Command Handler

    public function getDeleteCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('DeleteCommandHandler.php'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Delete' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getDeleteCommandHandlerReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getDeleteCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('DeleteEspritPressCommandHandlerInterface.php'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Delete' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'Delete'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Toggle Command Handler (conditionally generated if entity has 'active' field)

    public function getToggleCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ToggleCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Toggle' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getToggleCommandHandlerReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getToggleCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('ToggleCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Toggle' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'Toggle'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Bulk Enable Command Handler (conditionally generated if entity has 'active' field)

    public function getBulkEnableCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkEnableCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkEnable' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getBulkCommandHandlerReplaces($entity, 'Enable'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkEnableCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkEnableCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkEnable' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'BulkEnable'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Bulk Disable Command Handler (conditionally generated if entity has 'active' field)

    public function getBulkDisableCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDisableCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkDisable' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getBulkCommandHandlerReplaces($entity, 'Disable'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkDisableCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDisableCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkDisable' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'BulkDisable'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Bulk Delete Command Handler

    public function getBulkDeleteCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDeleteCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkDelete' . Str::ucfirst($entity['name']) . 'CommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getBulkCommandHandlerReplaces($entity, 'Delete'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getBulkDeleteCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('BulkDeleteCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('BulkDelete' . Str::ucfirst($entity['name']) . 'CommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'BulkDelete'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Update Position Command Handler (conditionally generated if entity has 'position' field)

    public function getUpdatePositionCommandHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('UpdatePositionCommandHandler.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Update' . Str::ucfirst($entity['name']) . 'PositionCommandHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getUpdatePositionCommandHandlerReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getUpdatePositionCommandHandlerInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('UpdatePositionCommandHandlerInterface.stub'));
        $stub->setTo($this->getModulePath());
        $stub->setName('Update' . Str::ucfirst($entity['name']) . 'PositionCommandHandlerInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandHandlerInterfaceReplaces($entity, 'UpdatePosition'));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    // Helper methods

    private function getStubPath(string $filename): string
    {
        return $this->config->getStubPath() . 'src/CommandHandler/' . $filename;
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/CommandHandler';
    }

    private function getAddCommandHandlerReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        $build = $this->generateBuildCode($entity, true);
        $buildLang = $this->generateBuildLangCode($entity);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'build' => $build,
            'buildLang' => $buildLang
        ];
    }

    private function getEditCommandHandlerReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        $build = $this->generateBuildCode($entity);
        $buildLang = $this->generateBuildLangCode($entity);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'entityName' => $entityName,
            'build' => $build,
            'buildLang' => $buildLang
        ];
    }

    private function getDeleteCommandHandlerReplaces(array $entity): array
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

    private function getToggleCommandHandlerReplaces(array $entity): array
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

    private function getBulkCommandHandlerReplaces(array $entity, string $action): array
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

    private function getCommandHandlerInterfaceReplaces(array $entity, string $prefix): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName
        ];
    }

    private function getUpdatePositionCommandHandlerReplaces(array $entity): array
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

    private function generateBuildCode(array $entity, $create = false): string
    {
        $code = '';
        $entityName = Str::camel($entity['name']);
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            if (isset($field['isMultilang']) && $field['isMultilang']) {
                continue; // Skip multilingual fields
            }

            $name = $field['name'];
            $methodName = 'get' . Str::ucfirst(Str::camel($name));
            $setMethodName = 'set' . Str::ucfirst(Str::camel($name));

            $code .= "\$" . $entityName . "->$setMethodName(\$command->$methodName());\n            ";
        }

        if ($isMultistore) {
            $code .= "\$" . $entityName . "->setIdShop(\$command->getIdShop());\n";
        }

        if ($hasSortPosition && $create) {
            $code .= "        \$position = \$this->repository->getNextPosition();\n";
            $code .= "        \$" . $entityName . "->setPosition(\$position);\n";
        }

        return rtrim($code);
    }

    private function generateBuildLangCode(array $entity): string
    {
        $code = '';
        $entityName = Str::camel($entity['name']);

        foreach ($entity['fields'] as $field) {
            if (!(isset($field['isMultilang']) && $field['isMultilang'])) {
                continue; // Skip non-multilingual fields
            }

            $name = $field['name'];
            $methodName = 'get' . Str::ucfirst(Str::camel($name));
            $setMethodName = 'set' . Str::ucfirst(Str::camel($name));

            $code .= "if (isset(\$command->$methodName()[\$language->getId()])) {
                    \${$entityName}Lang->$setMethodName(\$command->$methodName()[\$language->getId()]);
                }\n                ";
        }

        return rtrim($code);
    }
}
