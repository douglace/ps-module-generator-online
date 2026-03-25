<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\Command;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class AbstractCommand implements ModuleSubInterface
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
        return $this->config->getStubPath() . 'src/Command/AbstractCommand.stub';
    }

    private function getCommandInterfaceStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Command/CommandInterface.stub';
    }

    private function getAbstractBulkCommandStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Command/AbstractBulkCommand.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src';
    }

    private function getAbstractCommandReplaces(array $entity): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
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
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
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

    private function generateProperties(array $entity): string
    {
        $properties = '';
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $isMultilang = isset($field['isMultilang']) && $field['isMultilang'];

            $properties .= "    /**\n";
            if ($isMultilang) {
                $properties .= "     * @var {$type}[]\n";
            } else {
                $properties .= "     * @var {$type}\n";
            }
            $properties .= "     */\n";
            $properties .= "    private \${$name};\n\n";
        }

        if ($isMultistore) {
            $properties .= "    /**\n";
            $properties .= "     * @var int\n";
            $properties .= "     */\n";
            $properties .= "    private \$id_shop;\n\n";
        }

        if ($hasSortPosition) {
            $properties .= "    /**\n";
            $properties .= "     * @var int\n";
            $properties .= "     */\n";
            $properties .= "    private \$position;\n\n";
        }

        // ManyToOne relations
        foreach ($entity['relations'] ?? [] as $relation) {
            if ($relation['type'] === 'many_to_one') {
                $fieldName = 'id_' . $relation['fieldName'];
                $properties .= "    /**\n";
                $properties .= "     * @var int|null\n";
                $properties .= "     */\n";
                $properties .= "    private \${$fieldName};\n\n";
            }
        }

        return $properties;
    }

    private function generateGetters(array $entity): string
    {
        $EntityName = Str::ucfirst($entity['name']);
        $getters = '';
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];

        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $methodName = 'get' . Str::ucfirst(Str::camel($name));
            $isMultilang = isset($field['isMultilang']) && $field['isMultilang'];

            $getters .= "    /**\n";
            if ($isMultilang) {
                $getters .= "     * @return {$type}[]\n";
            } else {
                $getters .= "     * @return {$type}\n";
            }
            $getters .= "     */\n";
            if ($isMultilang) {
                $getters .= "    public function {$methodName}(): array\n";
            } else {
                $getters .= "    public function {$methodName}()\n";
            }
            $getters .= "    {\n";
            $getters .= "        return \$this->{$name};\n";
            $getters .= "    }\n\n";
        }

        if ($isMultistore) {
            $getters .= "    /**\n";
            $getters .= "     * @return int\n";
            $getters .= "     */\n";
            $getters .= "    public function getIdShop(): int\n";
            $getters .= "    {\n";
            $getters .= "        return \$this->id_shop;\n";
            $getters .= "    }\n\n";
        }

        if ($hasSortPosition) {
            $getters .= "    /**\n";
            $getters .= "     * @return int\n";
            $getters .= "     */\n";
            $getters .= "    public function getPosition(): int\n";
            $getters .= "    {\n";
            $getters .= "        return \$this->position;\n";
            $getters .= "    }\n\n";
        }

        // ManyToOne relations
        foreach ($entity['relations'] ?? [] as $relation) {
            if ($relation['type'] === 'many_to_one') {
                $fieldName = 'id_' . $relation['fieldName'];
                $methodName = 'get' . Str::ucfirst(Str::camel($fieldName));
                $getters .= "    /**\n";
                $getters .= "     * @return int|null\n";
                $getters .= "     */\n";
                $getters .= "    public function {$methodName}()\n";
                $getters .= "    {\n";
                $getters .= "        return \$this->{$fieldName};\n";
                $getters .= "    }\n\n";
            }
        }

        return $getters;
    }

    private function generateSetters(array $entity): string
    {
        $EntityName = Str::ucfirst($entity['name']);
        $setters = '';
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $methodName = 'set' . Str::ucfirst(Str::camel($name));
            $isMultilang = isset($field['isMultilang']) && $field['isMultilang'];

            $setters .= "    /**\n";
            if ($isMultilang) {
                $setters .= "     * @param {$type}[] \${$name}\n";
            } else {
                $setters .= "     * @param {$type} \${$name}\n";
            }
            $setters .= "     */\n";
            if ($isMultilang) {
                $setters .= "    public function {$methodName}(array \${$name}): {$EntityName}CommandInterface\n";
            } else {
                $setters .= "    public function {$methodName}(\${$name}): {$EntityName}CommandInterface\n";
            }
            $setters .= "    {\n";
            $setters .= "        \$this->{$name} = \${$name};\n";
            $setters .= "        return \$this;\n";
            $setters .= "    }\n\n";
        }

        if ($isMultistore) {
            $setters .= "    /**\n";
            $setters .= "     * @param int id_shop\n";
            $setters .= "     */\n";
            $setters .= "    public function setIdShop(int \$id_shop): {$EntityName}CommandInterface\n";
            $setters .= "    {\n";
            $setters .= "        \$this->id_shop = \$id_shop;\n";
            $setters .= "        return \$this;\n";
            $setters .= "    }\n\n";
        }

        if ($hasSortPosition) {
            $setters .= "    /**\n";
            $setters .= "     * @param int position\n";
            $setters .= "     */\n";
            $setters .= "    public function setPosition(int \$position): {$EntityName}CommandInterface\n";
            $setters .= "    {\n";
            $setters .= "        \$this->position = \$position;\n";
            $setters .= "        return \$this;\n";
            $setters .= "    }\n\n";
        }

        // ManyToOne relations
        foreach ($entity['relations'] ?? [] as $relation) {
            if ($relation['type'] === 'many_to_one') {
                $fieldName = 'id_' . $relation['fieldName'];
                $methodName = 'set' . Str::ucfirst(Str::camel($fieldName));
                $setters .= "    /**\n";
                $setters .= "     * @param int|null \${$fieldName}\n";
                $setters .= "     */\n";
                $setters .= "    public function {$methodName}(\${$fieldName}): {$EntityName}CommandInterface\n";
                $setters .= "    {\n";
                $setters .= "        \$this->{$fieldName} = \${$fieldName};\n";
                $setters .= "        return \$this;\n";
                $setters .= "    }\n\n";
            }
        }

        return $setters;
    }

    private function generateInterfaceMethods(array $entity): string
    {
        $methods = '';
        $EntityName = Str::ucfirst($entity['name']);
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            $name = $field['name'];
            $type = $this->mapPhpType($field['type']);
            $getMethodName = 'get' . Str::ucfirst(Str::camel($name));
            $setMethodName = 'set' . Str::ucfirst(Str::camel($name));
            $isMultilang = isset($field['isMultilang']) && $field['isMultilang'];

            // Getter
            $methods .= "    /**\n";
            if ($isMultilang) {
                $methods .= "     * @return {$type}[]\n";
            } else {
                $methods .= "     * @return {$type}\n";
            }
            $methods .= "     */\n";
            if ($isMultilang) {
                $methods .= "    public function {$getMethodName}(): array;\n\n";
            } else {
                $methods .= "    public function {$getMethodName}();\n\n";
            }

            // Setter
            $methods .= "    /**\n";
            if ($isMultilang) {
                $methods .= "     * @param {$type}[] \${$name}\n";
            } else {
                $methods .= "     * @param {$type} \${$name}\n";
            }
            $methods .= "     * @return {$EntityName}CommandInterface\n";
            $methods .= "     */\n";
            if ($isMultilang) {
                $methods .= "    public function {$setMethodName}(array \${$name}): {$EntityName}CommandInterface;\n\n";
            } else {
                $methods .= "    public function {$setMethodName}(\${$name}): {$EntityName}CommandInterface;\n\n";
            }
        }

        if ($isMultistore) {
            $name = 'id_shop';
            $type = 'int';
            $getMethodName = 'getIdShop';
            $setMethodName = 'setIdShop';

            $methods .= "    /**\n";
            $methods .= "     * @param int \n";
            $methods .= "     */\n";
            $methods .= "    public function getIdShop(): int;\n\n";

            $methods .= "    /**\n";
            $methods .= "     * @param int \${$name}\n";
            $methods .= "     * @return {$EntityName}CommandInterface\n";
            $methods .= "     */\n";
            $methods .= "    public function setIdShop(int \${$name}): {$EntityName}CommandInterface;\n\n";
        }

        if ($hasSortPosition) {
            $name = 'position';
            $type = 'int';
            $getMethodName = 'getPosition';
            $setMethodName = 'setPosition';

            $methods .= "    /**\n";
            $methods .= "     * @return int\n";
            $methods .= "     */\n";
            $methods .= "    public function getPosition(): int;\n\n";

            $methods .= "    /**\n";
            $methods .= "     * @param int \${$name}\n";
            $methods .= "     * @return {$EntityName}CommandInterface\n";
            $methods .= "     */\n";
            $methods .= "    public function setPosition(int \${$name}): {$EntityName}CommandInterface;\n\n";
        }

        // ManyToOne relations
        foreach ($entity['relations'] ?? [] as $relation) {
            if ($relation['type'] === 'many_to_one') {
                $fieldName = 'id_' . $relation['fieldName'];
                $getMethod = 'get' . Str::ucfirst(Str::camel($fieldName));
                $setMethod = 'set' . Str::ucfirst(Str::camel($fieldName));

                $methods .= "    public function {$getMethod}();\n\n";
                $methods .= "    public function {$setMethod}(\${$fieldName}): {$EntityName}CommandInterface;\n\n";
            }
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
        return !empty($this->config->getEntities());
    }
}
