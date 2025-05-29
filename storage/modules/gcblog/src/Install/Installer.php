<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Install;

use Language;
use Module;
use Tab;
use Db;

class Installer
{

    /**
     * @var array[]
     */
    private $tabs = [
            [
        'class_name' => 'AdminCategoryController',
        'parent_class_name' => 'CONFIGURE',
        'name' => 'Tab AdminCategoryController',
        'wording' => 'Tab AdminCategoryController',
        'wording_domain' => 'Modules.Gcblog.Admin',
    ],
    [
        'class_name' => 'AdminArticleController',
        'parent_class_name' => 'CONFIGURE',
        'name' => 'Tab AdminArticleController',
        'wording' => 'Tab AdminArticleController',
        'wording_domain' => 'Modules.Gcblog.Admin',
    ],

    ];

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
            if (!$this->installTab()) {
                return false;
            }

        if (!$this->installDatabase()) {
            return false;
        }

        return true;
    }

    public function unInstall(): bool
    {
            if (!$this->unInstallTab()) {
                return false;
            }

            if (!$this->unInstallDatabase()) {
                return false;
            }

        return true;
    }

    public function registerHooks(): bool
    {
        return $this->module->registerHook([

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


    /**
     * Installer un nouvelle onglet en admin
     */
    protected function installTab(): bool
    {
        $languages = Language::getLanguages();

        foreach ($this->tabs as $t) {
            $exist = Tab::getIdFromClassName($t['class_name']);
            if(!$exist) {
                $tab = new Tab();
                $tab->active = true;
                $tab->enabled = true;
                $tab->module = $this->module->name;
                $tab->class_name = $t['class_name'];
                $tab->id_parent = (int)Tab::getInstanceFromClassName($t['parent_class_name'])->id;

                foreach ($languages as $language) {
                    $tab->name[$language['id_lang']] = $t['name'];
                }

                $tab->wording = $t['wording'] ?? "";
                $tab->wording_domain = $t['wording_domain'] ?? "";
                $tab->save();
            }

        }
        return true;
    }

    /**
     * Installer un nouvelle onglet en admin
     * @throws \PrestaShopException
     */
    protected function unInstallTab(): bool
    {
        foreach ($this->tabs as $t) {
            $id = Tab::getIdFromClassName($t['class_name']);
            if ($id) {
                $tab = new Tab($id);
                $tab->delete();
            }
        }

        return true;
    }

}