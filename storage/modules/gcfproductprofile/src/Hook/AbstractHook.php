<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Hook;

use Module;
use Context;

abstract class AbstractHook
{
    /**
     * @var array
     */
    private array $params = [];

    /**
     * @var Module
     */
    private Module $module;

    /**
     * @var Context|null
     */
    private $context;

    /**
     * @param Module $module
     * @param array $params
     */
    public function __construct(Module $module, array $params = [])
    {
        $this->module = $module;
        $this->params = $params;
        $this->context = Context::getContext();
    }

    /**
     * @return array
     */
    public function getParams()
    {
        return $this->params;
    }

    /**
     * @return mixed
     */
    public function getParam($key)
    {
        return isset($this->params[$key]) ? $this->params[$key] : null;
    }

    /**
     * @return Context
     */
    public function getContext()
    {
        return $this->context;
    }

    public function getModule()
    {
        return $this->module;
    }

    protected function trans($id, $params = [], $domain = null, $local = null): string
    {
        if (!$domain) {
            $domain = "Modules.".ucfirst($this->getModuleName()).".Hook";
        }
        return $this->getModule()->getTranslator()->trans($id,$params, $domain, $local);
    }

    protected function getModuleName()
    {
        return $this->module->name;
    }

    /**
     * Execute le hook
     */
    abstract public function run();
}