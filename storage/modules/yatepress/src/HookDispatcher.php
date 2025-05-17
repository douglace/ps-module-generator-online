<?php

namespace Yateo\Yatepress;

use Yateo\Yatepress\Hook\AbstractHook;
use Yateo\Yatepress\Hook\MonPremierHookPerso;
use Yateo\Yatepress\Hook\DisplayHome;

use Module;

class HookDispatcher
{

    /**
     * @var AbstractHook[]
     */
    public const HOOK_CLASSES = [
            MonPremierHookPerso::class,
    DisplayHome::class,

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