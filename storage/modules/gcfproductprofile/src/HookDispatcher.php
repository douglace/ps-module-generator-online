<?php

namespace Dilios\Gcfproductprofile;

use Dilios\Gcfproductprofile\Hook\AbstractHook;
use Dilios\Gcfproductprofile\Hook\ActionAfterUpdateProductFormHandler;
use Dilios\Gcfproductprofile\Hook\ActionGetProductPropertiesAfter;
use Dilios\Gcfproductprofile\Hook\ActionProductFormBuilderModifier;
use Dilios\Gcfproductprofile\Hook\ActionProductGridFilterFormModifier;
use Dilios\Gcfproductprofile\Hook\ActionProductGridQueryBuilderModifier;
use Dilios\Gcfproductprofile\Hook\ActionProductGridDefinitionModifier;

use Module;

class HookDispatcher
{

    /**
     * @var AbstractHook[]
     */
    public const HOOK_CLASSES = [
        ActionGetProductPropertiesAfter::class,
        ActionProductFormBuilderModifier::class,
        ActionAfterUpdateProductFormHandler::class,
        ActionProductGridFilterFormModifier::class,
        ActionProductGridQueryBuilderModifier::class,
        ActionProductGridDefinitionModifier::class,

    ];

    /**
     * @var Module
     */
    private Module $module;

    public function __construct(Module $module)
    {
        $this->module = $module;
    }

    /**
     * @param string $hookName
     * @return bool|string
     */
    private function isAvailableHook(string $hookName)
    {
        $cls = trim($hookName, 'hook');
        foreach (self::HOOK_CLASSES as $hook)
        {
            if (str_contains($hook, $cls)) {
                return $hook;
            }
        }
        return false;
    }

    public function dispatch(string $hookName, array $params = [])
    {
        $availableHook = $this->isAvailableHook($hookName);
        if(!$availableHook) return null;

        /**
         *@var AbstractHook $hook
         */
        $hook = new $availableHook($this->module, $params);
        return $hook->run();
    }


}