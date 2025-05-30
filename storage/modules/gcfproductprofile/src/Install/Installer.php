<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Install;

use Language;
use Module;
use Tab;
use Db;

class Installer
{

    /**
     * @var Module
     */
    private Module $module;

    public function __construct(Module $module)
    {
        $this->module = $module;
    }

    public function install(): bool
    {
        if (!$this->registerHooks()) {
            return false;
        }
        if (!$this->installDatabase()) {
            return false;
        }

        return true;
    }

    public function unInstall(): bool
    {
            if (!$this->unInstallDatabase()) {
                return false;
            }

        return true;
    }

    public function registerHooks(): bool
    {
        return $this->module->registerHook([

            'actionGetProductPropertiesAfter',
            'actionProductFormBuilderModifier',
            'actionAfterUpdateProductFormHandler',
            'actionProductGridDefinitionModifier',
            'actionProductGridQueryBuilderModifier',
            'actionProductGridFilterFormModifier',

        ]);
    }

    public function installDatabase(): bool
    {
        return $this->executeQueries(Database::installQueries());
    }

    public function unInstallDatabase(): bool
    {
        return $this->executeQueries(Database::uninstallQueries());
    }

    /**
     * @param array $queries
     * @return bool
     */
    protected function executeQueries(array $queries) : bool
    {
        if (empty($queries)) return true;
        foreach ($queries as $query) {
            if(!Db::getInstance()->execute($query)) {
                return false;
            }
        }
        return true;
    }


}