<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Src\Install;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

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
        $stub = new Stub;
        $stub->setFrom($this->getStubPath().'/installer.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName('Installer');
        $stub->setExt('php');
        $stub->setReplaces($this->getInstallerReplaces());
        $stub->setConditions($this->getInstallerConditions());
        $stub->setCanGenerate($this->canGenerate());

        return $stub;
    }

    public function getDatabaseStub(): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getStubPath().'/database.stub');
        $stub->setTo($this->getModulePath());
        $stub->setName('Database');
        $stub->setExt('php');
        $stub->setReplaces($this->getDatabaseReplaces());
        $stub->setConditions($this->getDatabaseConditions());
        $stub->setCanGenerate($this->canGenerate());

        return $stub;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath().'src/Install';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath().'/src/Install';
    }

    public function canGenerate(): bool
    {
        return true;
    }

    private function entityHasField(array $entity, string $fieldName): bool
    {
        foreach ($entity['fields'] ?? [] as $field) {
            if (($field['name'] ?? '') === $fieldName) {
                return true;
            }
        }

        return false;
    }

    private function isPaymentModule(): bool
    {
        $hooks = $this->config->getHooks();
        foreach ($hooks as $hook) {
            $name = strtolower($hook['name'] ?? '');
            if (str_contains($name, 'payment') || str_contains($name, 'validateorder')) {
                return true;
            }
        }

        return false;
    }

    public function getInstallerReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $moduleName = Str::snake($this->config->getModuleName());
        $displayName = $this->config->getDisplayName();
        $adminControllers = $this->config->getAdminControllers();
        $tabsReplaces = '';

        $tabsReplaces .= "    [\n";
        $tabsReplaces .= "        'class_name' => 'Admin{$ModuleName}Controller',\n";
        $tabsReplaces .= "        'parent_class_name' => 'CONFIGURE',\n";
        $tabsReplaces .= "        'name' => '{$displayName}',\n";
        $tabsReplaces .= "        'wording' => '{$displayName}',\n";
        $tabsReplaces .= "        'wording_domain' => 'Modules.{$ModuleName}.Admin',\n";
        $tabsReplaces .= "    ],\n";

        foreach ($adminControllers as $adminController) {
            $className = $adminController['name'];
            $name = ! empty($adminController['sidebarTitle'])
                ? $adminController['sidebarTitle']
                : Str::replaceFirst('Admin', '', Str::replaceFirst('Controller', '', $className));

            $tabsReplaces .= "    [\n";
            $tabsReplaces .= "        'class_name' => '{$className}',\n";
            $tabsReplaces .= "        'parent_class_name' => 'Admin{$ModuleName}Controller',\n";
            $tabsReplaces .= "        'name' => '{$name}',\n";
            $tabsReplaces .= "        'wording' => '{$name}',\n";
            $tabsReplaces .= "        'wording_domain' => 'Modules.{$ModuleName}.Admin',\n";
            $tabsReplaces .= "    ],\n";
        }

        $hooksNames = '';
        $hooks = $this->config->getHooks();
        $registeredHooks = [];
        foreach ($hooks as $hook) {
            $hooksNames .= "        '{$hook['name']}',\n";
            $registeredHooks[] = strtolower($hook['name']);
        }

        // Auto-add payment hooks if payment module detected
        if ($this->isPaymentModule()) {
            foreach (['paymentOptions', 'paymentReturn'] as $paymentHook) {
                if (! in_array(strtolower($paymentHook), $registeredHooks)) {
                    $hooksNames .= "        '{$paymentHook}',\n";
                }
            }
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
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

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
        $entities = $this->config->getEntities();
        $moduleName = Str::snake($this->config->getModuleName());

        if (! empty($entities)) {
            foreach ($entities as $entity) {
                $tableName = $moduleName.'_'.Str::lower($entity['name']);
                $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}` (\n";
                $queries .= '    `id_'.$tableName."` INT(11) AUTO_INCREMENT NOT NULL,\n";

                // Ajouter id_shop si l'entité est multiboutique
                if (isset($entity['isMultistore']) && $entity['isMultistore']) {
                    $queries .= "    `id_shop` INT(11) NOT NULL,\n";
                }

                if (isset($entity['hasSortPosition']) && $entity['hasSortPosition']) {
                    $queries .= "    `position` INT(11) NULL,\n";
                }

                foreach ($entity['fields'] as $field) {
                    if (isset($field['isMultilang']) && $field['isMultilang']) {
                        continue;
                    }
                    // Repeater sub_entity: no column in parent table (uses relation)
                    if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                        continue;
                    }
                    $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                    $queries .= "    `{$field['name']}` {$type}  NULL,\n";
                }

                // ManyToOne relation FK columns
                foreach ($entity['relations'] ?? [] as $relation) {
                    if ($relation['type'] === 'many_to_one') {
                        $fkName = 'id_'.$relation['fieldName'];
                        $queries .= "    `{$fkName}` INT(11) NULL,\n";
                    }
                }

                $queries .= "    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
                $queries .= "    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
                $queries .= '    PRIMARY KEY (`id_'.$tableName.'`)';

                // Index sur id_shop si multiboutique
                if (isset($entity['isMultistore']) && $entity['isMultistore']) {
                    $queries .= ",\n    KEY `id_shop` (`id_shop`)";
                }

                // Index sur active pour filtrage front-office
                if ($this->entityHasField($entity, 'active')) {
                    $queries .= ",\n    KEY `active` (`active`)";
                }

                // Index sur position pour tri
                if (isset($entity['hasSortPosition']) && $entity['hasSortPosition']) {
                    $queries .= ",\n    KEY `position` (`position`)";
                }

                // Index sur FK relations
                foreach ($entity['relations'] ?? [] as $relation) {
                    if ($relation['type'] === 'many_to_one') {
                        $fkName = 'id_'.$relation['fieldName'];
                        $queries .= ",\n    KEY `{$fkName}` (`{$fkName}`)";
                    }
                }

                $queries .= "\n";
                $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";

                // Tables enfant pour les repeater sub_entity
                foreach ($entity['fields'] as $field) {
                    if ($field['type'] !== 'repeater' || ($field['repeaterMode'] ?? 'sub_entity') !== 'sub_entity') {
                        continue;
                    }
                    $childTableName = $tableName.'_'.Str::lower(Str::snake($field['name']));
                    $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$childTableName}` (\n";
                    $queries .= "    `id_{$childTableName}` INT(11) AUTO_INCREMENT NOT NULL,\n";
                    $queries .= "    `id_parent` INT(11) NOT NULL,\n";
                    $queries .= "    `position` INT(11) DEFAULT 0,\n";

                    foreach ($field['repeaterFields'] ?? [] as $subField) {
                        if (! empty($subField['isMultilang'])) {
                            continue;
                        }
                        $subType = $this->getDatabaseFieldType($subField['type'], $subField['enumValues'] ?? []);
                        $queries .= "    `{$subField['name']}` {$subType} NULL,\n";
                    }

                    $queries .= "    PRIMARY KEY (`id_{$childTableName}`),\n";
                    $queries .= "    KEY `id_parent` (`id_parent`)\n";
                    $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";

                    // Lang table for child if needed
                    $hasMultilangSubField = false;
                    foreach ($field['repeaterFields'] ?? [] as $subField) {
                        if (! empty($subField['isMultilang'])) {
                            $hasMultilangSubField = true;
                            break;
                        }
                    }
                    if ($hasMultilangSubField) {
                        $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$childTableName}_lang` (\n";
                        $queries .= "    `id_{$childTableName}` INT(11) NOT NULL,\n";
                        $queries .= "    `id_lang` INT(11) NOT NULL,\n";
                        foreach ($field['repeaterFields'] ?? [] as $subField) {
                            if (empty($subField['isMultilang'])) {
                                continue;
                            }
                            $subType = $this->getDatabaseFieldType($subField['type'], $subField['enumValues'] ?? []);
                            $queries .= "    `{$subField['name']}` {$subType} NULL,\n";
                        }
                        $queries .= "    PRIMARY KEY (`id_{$childTableName}`, `id_lang`)\n";
                        $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
                    }
                }

                if ($entity['isMultilang']) {
                    $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}_lang` (\n";
                    $queries .= "    `id_lang` INT(11) NOT NULL,\n";
                    $queries .= '    `id_'.$tableName."` INT(11) NOT NULL,\n";
                    foreach ($entity['fields'] as $field) {
                        if (! isset($field['isMultilang']) || ! $field['isMultilang']) {
                            continue;
                        }
                        $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                        $queries .= "    `{$field['name']}` {$type}  NULL,\n";
                    }
                    $queries .= '    PRIMARY KEY (`id_'.$tableName."`, `id_lang`)\n";
                    $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
                }

                // Table galerie d'images
                if (! empty($entity['hasImageGallery'])) {
                    $imgTableName = $tableName.'_image';
                    $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$imgTableName}` (\n";
                    $queries .= "    `id_{$imgTableName}` INT(11) AUTO_INCREMENT NOT NULL,\n";
                    $queries .= "    `id_parent` INT(11) NOT NULL,\n";
                    $queries .= "    `position` INT(11) DEFAULT 0,\n";
                    $queries .= "    `cover` TINYINT(1) DEFAULT 0,\n";
                    $queries .= "    PRIMARY KEY (`id_{$imgTableName}`),\n";
                    $queries .= "    KEY `id_parent` (`id_parent`),\n";
                    $queries .= "    KEY `cover` (`cover`)\n";
                    $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";

                    if (! empty($entity['galleryHasLegend'])) {
                        $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$imgTableName}_lang` (\n";
                        $queries .= "    `id_{$imgTableName}` INT(11) NOT NULL,\n";
                        $queries .= "    `id_lang` INT(11) NOT NULL,\n";
                        $queries .= "    `legend` VARCHAR(255) NULL,\n";
                        $queries .= "    `alt` VARCHAR(255) NULL,\n";
                        $queries .= "    PRIMARY KEY (`id_{$imgTableName}`, `id_lang`)\n";
                        $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
                    }
                }

                // Tables pivot pour les relations ManyToMany
                foreach ($entity['relations'] ?? [] as $relation) {
                    if ($relation['type'] !== 'many_to_many') {
                        continue;
                    }
                    $pivotTableName = $moduleName.'_'.Str::lower(Str::snake($relation['fieldName']));
                    $targetTableName = $moduleName.'_'.Str::lower($relation['targetEntity']);
                    $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$pivotTableName}` (\n";
                    $queries .= "    `id_{$tableName}` INT(11) NOT NULL,\n";
                    $queries .= "    `id_{$targetTableName}` INT(11) NOT NULL,\n";
                    $queries .= "    PRIMARY KEY (`id_{$tableName}`, `id_{$targetTableName}`)\n";
                    $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
                }
            }
        }

        // Tables custom product
        if ($this->hasCustomProduct()) {
            $customProductTableName = "custom_product_{$moduleName}";
            $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$customProductTableName}` (\n";
            $queries .= "    `id` INT(11) AUTO_INCREMENT NOT NULL,\n";
            $queries .= "    `id_product` INT(11) NOT NULL,\n";

            // Ajouter id_shop si au moins une feature produit est multiboutique
            if ($this->hasMultistoreProductFeatures()) {
                $queries .= "    `id_shop` INT(11) NOT NULL,\n";
            }

            // Ajouter les champs des features produit (non multilingues)
            $productFeatures = $this->getProductFeatures();
            foreach ($productFeatures as $feature) {
                if (! isset($feature['fields']) || ! is_array($feature['fields'])) {
                    continue;
                }

                foreach ($feature['fields'] as $field) {
                    if (isset($field['isLangField']) && $field['isLangField']) {
                        continue; // Champs multilingues dans la table _lang
                    }
                    $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                    $queries .= "    `{$field['name']}` {$type} NULL,\n";
                }
            }

            $queries .= "    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
            $queries .= "    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n";
            $queries .= "    PRIMARY KEY (`id`),\n";
            $queries .= '    KEY `id_product` (`id_product`)';

            // Ajouter une clé pour id_shop si multiboutique
            if ($this->hasMultistoreProductFeatures()) {
                $queries .= ",\n    KEY `id_shop` (`id_shop`)";
            }

            $queries .= "\n";
            $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";

            // Table custom product lang si nécessaire
            if ($this->hasLangFields()) {
                $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$customProductTableName}_lang` (\n";
                $queries .= "    `id_custom_product` INT(11) NOT NULL,\n";
                $queries .= "    `id_lang` INT(11) NOT NULL,\n";

                // Ajouter les champs multilingues des features produit
                foreach ($productFeatures as $feature) {
                    if (! isset($feature['fields']) || ! is_array($feature['fields'])) {
                        continue;
                    }

                    foreach ($feature['fields'] as $field) {
                        if (! isset($field['isLangField']) || ! $field['isLangField']) {
                            continue; // Seulement les champs multilingues
                        }
                        $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                        $queries .= "    `{$field['name']}` {$type} NULL,\n";
                    }
                }

                $queries .= "    PRIMARY KEY (`id_custom_product`, `id_lang`)\n";
                $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
            }
        }

        $tables = $this->config->getTables();

        if (! empty($tables)) {
            foreach ($tables as $table) {
                $tableName = $moduleName.'_'.$table['name'];
                $queries .= "\$queries[] = \"CREATE TABLE IF NOT EXISTS `\" . _DB_PREFIX_ . \"{$tableName}` (\n";

                foreach ($table['fields'] as $field) {
                    $type = $this->getDatabaseFieldType($field['type'], $field['enumValues'] ?? []);
                    $queries .= "    `{$field['name']}` {$type} NOT NULL,\n";
                }

                $queries = rtrim($queries, ",\n")."\n"; // retire la virgule finale
                $queries .= ') ENGINE="'.'._MYSQL_ENGINE_."'." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\";\n\n";
            }
        }

        return $queries;
    }

    public function getDatabaseFieldType(string $type, $enumValues = []): string
    {
        switch ($type) {
            case 'date':
                return 'DATETIME';
            case 'integer':
                return 'INT(11)';
            case 'decimal':
                return 'DECIMAL(10, 2)';
            case 'string':
                return 'VARCHAR(255)';
            case 'text':
                return 'TEXT';
            case 'enum':
                if (is_array($enumValues)) {
                    $data = implode(',', array_map(function ($value) {
                        return "'".$value."'";
                    }, $enumValues));
                } else {
                    $data = explode(',', $enumValues);
                    $data = implode(',', array_map(function ($value) {
                        return "'".$value."'";
                    }, $data));
                }

                return "ENUM($data)";
            case 'boolean':
                return 'TINYINT(1)';
            case 'repeater':
                return 'LONGTEXT';
            default:
                return 'VARCHAR(255)';
        }
    }

    public function getUninstallQueries(): string
    {
        $queries = '';
        $entities = $this->config->getEntities();
        $moduleName = Str::snake($this->config->getModuleName());

        if (! empty($entities)) {
            foreach ($entities as $entity) {
                $tableName = $moduleName.'_'.Str::lower($entity['name']);

                // Drop repeater child tables first (FK constraint order)
                foreach ($entity['fields'] ?? [] as $field) {
                    if ($field['type'] === 'repeater' && ($field['repeaterMode'] ?? 'sub_entity') === 'sub_entity') {
                        $childTableName = $tableName.'_'.Str::lower(Str::snake($field['name']));
                        $hasMultilangSub = false;
                        foreach ($field['repeaterFields'] ?? [] as $subField) {
                            if (! empty($subField['isMultilang'])) {
                                $hasMultilangSub = true;
                                break;
                            }
                        }
                        if ($hasMultilangSub) {
                            $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$childTableName}_lang`\";\n";
                        }
                        $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$childTableName}`\";\n";
                    }
                }

                // Drop image gallery tables
                if (! empty($entity['hasImageGallery'])) {
                    $imgTableName = $tableName.'_image';
                    if (! empty($entity['galleryHasLegend'])) {
                        $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$imgTableName}_lang`\";\n";
                    }
                    $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$imgTableName}`\";\n";
                }

                // Drop pivot tables for ManyToMany relations
                foreach ($entity['relations'] ?? [] as $relation) {
                    if ($relation['type'] === 'many_to_many') {
                        $pivotTableName = $moduleName.'_'.Str::lower(Str::snake($relation['fieldName']));
                        $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$pivotTableName}`\";\n";
                    }
                }

                if ($entity['isMultilang']) {
                    $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}_lang`\";\n";
                }
                $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}`\";\n";
            }
        }

        // Suppression des tables custom product
        if ($this->hasCustomProduct()) {
            $customProductTableName = "custom_product_{$moduleName}";

            // Supprimer d'abord la table _lang si elle existe
            if ($this->hasLangFields()) {
                $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$customProductTableName}_lang`\";\n";
            }

            // Puis supprimer la table principale
            $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$customProductTableName}`\";\n";
        }

        $tables = $this->config->getTables();

        if (! empty($tables)) {
            foreach ($tables as $table) {
                $tableName = $moduleName.'_'.$table['name'];
                $queries .= "\$queries[] = \"DROP TABLE IF EXISTS `\" . _DB_PREFIX_ . \"{$tableName}`\";\n";
            }
        }

        return $queries;
    }

    public function getInstallerConditions(): array
    {
        return [
            'hasAdminController' => $this->config->hasAdminController(),
            'hasDatabase' => $this->config->hasDatabase(),
            'hasCustomProduct' => $this->hasCustomProduct(),
            'hasImage' => $this->hasEntityWithImage(),
        ];
    }

    private function hasEntityWithImage(): bool
    {
        foreach ($this->config->getEntities() as $entity) {
            if (! empty($entity['hasMainImage'])) {
                return true;
            }
        }

        return false;
    }

    public function getDatabaseConditions(): array
    {
        return [
            'hasCustomProduct' => $this->hasCustomProduct(),
        ];
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a des champs multilingues dans les features produit
     */
    private function hasLangFields(): bool
    {
        $features = $this->getProductFeatures();

        foreach ($features as $feature) {
            if (! isset($feature['fields']) || ! is_array($feature['fields'])) {
                continue;
            }

            foreach ($feature['fields'] as $field) {
                if (isset($field['isLangField']) && $field['isLangField']) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Récupère toutes les features avec pageType = "product"
     */
    private function getProductFeatures(): array
    {
        $features = $this->config->getFeatures();
        $productFeatures = [];

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                $productFeatures[] = $feature;
            }
        }

        return $productFeatures;
    }

    /**
     * Vérifie s'il y a des features produit multiboutique
     */
    private function hasMultistoreProductFeatures(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product' && isset($feature['isMultistore']) && $feature['isMultistore']) {
                return true;
            }
        }

        return false;
    }
}
