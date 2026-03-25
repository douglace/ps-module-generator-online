<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\CommandBuilder;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class CommandBuilder implements ModuleSubInterface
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
            $stubs[] = $this->getCommandBuilderStub($entity);
            $stubs[] = $this->getCommandBuilderInterfaceStub($entity);
        }

        return $stubs;
    }

    private function getCommandBuilderStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CommandBuilder.stub'));
        $stub->setTo($this->getModulePath() . '/CommandBuilder');
        $stub->setName(Str::ucfirst($entity['name']) . 'CommandBuilder');
        $stub->setExt('php');

        $replaces = $this->getBasicReplaces($entity);
        $replaces['build'] = $this->generateBuildMethod($entity);

        $stub->setReplaces($replaces);
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getCommandBuilderInterfaceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath('CommandBuilderInterface.stub'));
        $stub->setTo($this->getModulePath() . '/CommandBuilder');
        $stub->setName(Str::ucfirst($entity['name']) . 'CommandBuilderInterface');
        $stub->setExt('php');
        $stub->setReplaces($this->getBasicReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function generateBuildMethod(array $entity): string
    {
        $output = '';
        $isMultistore = isset($entity['isMultistore']) && $entity['isMultistore'];
        $hasSortPosition = isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
        foreach ($entity['fields'] as $field) {
            $fieldName = $field['name'];
            $camelCaseName = Str::ucfirst(Str::camel($fieldName));

            // Repeater sub_entity: skip (handled by Doctrine collection, not command)
            if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                continue;
            }

            $output .= "        if (isset(\$data['{$fieldName}'])) {\n";

            if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? '') === 'json') {
                // Repeater JSON: CollectionType sends array, ensure it's array before setting
                $output .= "            \$value = \$data['{$fieldName}'];\n";
                $output .= "            \$command->set" . $camelCaseName . "(is_array(\$value) ? \$value : []);\n";
            } elseif ($field['type'] === 'boolean') {
                $output .= "            \$command->set" . $camelCaseName . "((bool) \$data['{$fieldName}']);\n";
            } elseif ($field['type'] === 'integer') {
                $output .= "            \$command->set" . $camelCaseName . "((int) \$data['{$fieldName}']);\n";
            } elseif ($field['type'] === 'decimal') {
                $output .= "            \$command->set" . $camelCaseName . "((float) \$data['{$fieldName}']);\n";
            } elseif ($field['type'] === 'date') {
                $output .= "            \$command->set" . $camelCaseName . "(new \\DateTime(\$data['{$fieldName}']));\n";
            } else {
                // Pour string, text, enum ou autres types
                if (isset($field['isMultilang']) && $field['isMultilang']) {
                    $output .= "            \$command->set" . $camelCaseName . "(\$data['{$fieldName}']);\n";
                } else {
                    $output .= "            \$command->set" . $camelCaseName . "((string) \$data['{$fieldName}']);\n";
                }
            }

            $output .= "        }\n\n";
        }

        if ($isMultistore) {
            $output .= "        \$command->setIdShop((int) \Context::getContext()->shop->id);\n";
        }

        if ($hasSortPosition) {
            $output .= "        if (isset(\$data['position'])) {\n";
            $output .= "            \$command->setPosition((int) \$data['position']);\n";
            $output .= "        }\n\n";
        }

        // Relations ManyToOne
        foreach ($entity['relations'] ?? [] as $relation) {
            if ($relation['type'] === 'many_to_one') {
                $fieldName = 'id_' . $relation['fieldName'];
                $camelCaseName = Str::ucfirst(Str::camel($fieldName));

                $output .= "        if (isset(\$data['{$fieldName}'])) {\n";
                $output .= "            \$command->set" . $camelCaseName . "((int) \$data['{$fieldName}']);\n";
                $output .= "        }\n\n";
            }
        }

        // Supprimer le dernier saut de ligne
        if (!empty($output)) {
            $output = rtrim($output, "\n");
        }

        return $output;
    }

    private function getStubPath(string $stubName): string
    {
        return $this->config->getStubPath() . 'src/CommandBuilder/' . $stubName;
    }

    private function getModulePath(): string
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
