<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src\Install;


use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Installer implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        return [
            $this->getInstallerStub(),
            $this->getDatabaseStub(),
        ];
    }

    public function getInstallerStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath() . '/installer.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName("Installer");
        $stub->setExt("php");
        $stub->setReplaces($this->getInstallerReplaces());
        $stub->setConditions($this->getInstallerConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getDatabaseStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath() . '/database.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName("Database");
        $stub->setExt("php");
        $stub->setReplaces($this->getDatabaseReplaces());
        $stub->setConditions($this->getDatabaseConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Install';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src/Install';
    }

    public function canGenerate(): bool
    {
        return true;
    }

    public function getInstallerReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $adminControllers = $this->query->getAdminControllers();
        $tabsReplaces = '';

        foreach ($adminControllers as $adminController) {
            $name = Str::ucfirst($adminController['name']);

            $tabsReplaces .= "    [\n";
            $tabsReplaces .= "        'class_name' => '{$name}',\n";
            $tabsReplaces .= "        'parent_class_name' => 'CONFIGURE',\n";
            $tabsReplaces .= "        'name' => 'Tab {$name}',\n";
            $tabsReplaces .= "        'wording' => 'Tab {$name}',\n";
            $tabsReplaces .= "        'wording_domain' => 'Modules.{$ModuleName}.Admin',\n";
            $tabsReplaces .= "    ],\n";
        }

        $hooksNames = '';
        $hooks = $this->query->getHooks();
        foreach ($hooks as $hook) {
            $hooksNames .= "        '{$hook['name']}',\n";
        }

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'tabs' => $tabsReplaces,
            'hooksNames' => $hooksNames,
        ];
    }

    public function getDatabaseReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        return [
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'installQueries' => $this->getInstallQueries(),
            'uninstallQueries' => $this->getUninstallQueries(),
        ];
    }

    public function getInstallQueries(): string
    {
        $queries = '';
        $entities = $this->query->getEntities();
        $moduleName = Str::snake($this->query->getModuleName());

        if (!empty($entities)) {
            foreach ($entities as $entity) {
                $tableName = $moduleName . '_' . $entity['name'];
                $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}` (\n";
                $queries .= "    `id_" . $tableName . "` INT(11) AUTO_INCREMENT NOT NULL,\n";

                foreach ($entity['fields'] as $field) {
                    if (isset($field['isMultilang']) && $field['isMultilang']) {
                        continue;
                    }
                    $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                    $queries .= "    `{$field['name']}` {$type}  NULL,\n";
                }

                $queries .= "    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
                $queries .= "    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
                $queries .= "    PRIMARY KEY (`id_" . $tableName . "`)\n";
                $queries .= ') ENGINE="' . '._MYSQL_ENGINE_."' . " DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";

                if ($entity['isMultilang']) {
                    $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}_lang` (\n";
                    $queries .= "    `id_lang` INT(11) NOT NULL,\n";
                    $queries .= "    `id_" . $tableName . "` INT(11) NOT NULL,\n";
                    foreach ($entity['fields'] as $field) {
                        if (!isset($field['isMultilang']) || !$field['isMultilang']) {
                            continue;
                        }
                        $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                        $queries .= "    `{$field['name']}` {$type} NOT NULL,\n";
                    }
                    $queries .= "    PRIMARY KEY (`id_" . $tableName . "`, `id_lang`)\n";
                    $queries .= ') ENGINE="' . '._MYSQL_ENGINE_."' . " DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
                }
            }
        }

        $tables = $this->query->getTables();

        if (!empty($tables)) {
            foreach ($tables as $table) {
                $tableName = $moduleName . '_' . $table['name'];
                $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}` (\n";

                foreach ($table['fields'] as $field) {
                    $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                    $queries .= "    `{$field['name']}` {$type} NOT NULL,\n";
                }

                $queries = rtrim($queries, ",\n") . "\n"; // retire la virgule finale
                $queries .= ') ENGINE="' . '._MYSQL_ENGINE_."' . " DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
            }
        }

        return $queries;
    }


    public function getDatabaseFieldType(string $type, array $enumValues = []): string
    {
        switch ($type) {
            case 'date':
                return "DATETIME";
            case 'integer':
                return "INT(11)";
            case 'decimal':
                return "DECIMAL(10, 2)";
            case 'string':
                return "VARCHAR(255)";
            case 'text':
                return "TEXT";
            case 'enum':
                return "ENUM('" . implode("','", $enumValues) . "')";
            case 'boolean':
                return "TINYINT(1)";
            default:
                return "VARCHAR(255)";
        }
    }

    public function getUninstallQueries(): string
    {
        $queries = '';
        $entities = $this->query->getEntities();
        $moduleName = Str::snake($this->query->getModuleName());

        if (!empty($entities)) {
            foreach ($entities as $entity) {
                $tableName = $moduleName . '_' . $entity['name'];
                if ($entity['isMultilang']) {
                    $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}_lang`\";\n";
                }
                $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}`\";\n";
            }
        }

        $tables = $this->query->getTables();

        if (!empty($tables)) {
            foreach ($tables as $table) {
                $tableName = $moduleName . '_' . $table['name'];
                $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}`\";\n";
            }
        }

        return $queries;
    }


    public function getInstallerConditions(): array
    {
        return [
            'hasAdminController' => $this->query->hasAdminController(),
            'hasDatabase' => $this->query->hasDatabase(),
        ];
    }

    public function getDatabaseConditions(): array
    {
        return [];
    }
}
