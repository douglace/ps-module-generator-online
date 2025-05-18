<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Command;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class AbstractCommand implements ModuleSubInterface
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
            // Générer AbstractCommand pour chaque entité
            $stubs[] = $this->getAbstractCommandStub($entity);

            // Générer CommandInterface pour chaque entité
            $stubs[] = $this->getCommandInterfaceStub($entity);

            // Générer AbstractBulkCommand pour chaque entité
            $stubs[] = $this->getAbstractBulkCommandStub($entity);
        }

        return $stubs;
    }

    public function getAbstractCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getAbstractCommandStubPath());
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('Abstract' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getAbstractCommandReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getCommandInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getCommandInterfaceStubPath());
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName(Str::ucfirst($entity['name']) . 'CommandInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getCommandInterfaceReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    public function getAbstractBulkCommandStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getAbstractBulkCommandStubPath());
        $stub->setTo($this->getModulePath() . '/Command');
        $stub->setName('AbstractBulk' . Str::ucfirst($entity['name']) . 'Command');
        $stub->setExt('php');
        $stub->setReplaces($this->getAbstractBulkCommandReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    private function getAbstractCommandStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Command/AbstractCommand.stub';
    }

    private function getCommandInterfaceStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Command/CommandInterface.stub';
    }

    private function getAbstractBulkCommandStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Command/AbstractBulkCommand.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src';
    }

    private function getAbstractCommandReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);

        $properties = $this->generateProperties($entity);
        $getters = $this->generateGetters($entity);
        $setters = $this->generateSetters($entity);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'properties' => $properties,
            'getters' => $getters,
            'setters' => $setters
        ];
    }

    private function getCommandInterfaceReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $methods = $this->generateInterfaceMethods($entity);

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'EntityName' => $EntityName,
            'methods' => $methods
        ];
    }

    private function getAbstractBulkCommandReplaces(array $entity): array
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

    private function generateProperties(array $entity): string
    {
        $properties = '';

        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);

            $properties .= "    /**\n";
            $properties .= "     * @var {$type}\n";
            $properties .= "     */\n";
            $properties .= "    private \${$name};\n\n";
        }

        return $properties;
    }

    private function generateGetters(array $entity): string
    {
        $getters = '';

        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $methodName = 'get' . Str::ucfirst($name);

            $getters .= "    /**\n";
            $getters .= "     * @return {$type}\n";
            $getters .= "     */\n";
            $getters .= "    public function {$methodName}()\n";
            $getters .= "    {\n";
            $getters .= "        return \$this->{$name};\n";
            $getters .= "    }\n\n";
        }

        return $getters;
    }

    private function generateSetters(array $entity): string
    {
        $setters = '';

        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $methodName = 'set' . Str::ucfirst($name);

            $setters .= "    /**\n";
            $setters .= "     * @param {$type} \${$name}\n";
            $setters .= "     */\n";
            $setters .= "    public function {$methodName}(\${$name})\n";
            $setters .= "    {\n";
            $setters .= "        \$this->{$name} = \${$name};\n";
            $setters .= "    }\n\n";
        }

        return $setters;
    }

    private function generateInterfaceMethods(array $entity): string
    {
        $methods = '';

        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $getMethodName = 'get' . Str::ucfirst($name);

            $methods .= "    /**\n";
            $methods .= "     * @return {$type}\n";
            $methods .= "     */\n";
            $methods .= "    public function {$getMethodName}();\n\n";
        }

        return $methods;
    }

    private function mapPhpType(string $type): string
    {
        switch ($type) {
            case 'integer':
                return 'int';
            case 'decimal':
                return 'float';
            case 'text':
            case 'string':
            case 'enum':
                return 'string';
            case 'date':
                return '\DateTime';
            case 'boolean':
                return 'bool';
            default:
                return 'string';
        }
    }

    public function canGenerate(): bool
    {
        return !empty($this->query->getEntities());
    }
}
