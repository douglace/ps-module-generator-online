<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9;

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;

trait ModuleTrait
{
    public function __construct(protected ModuleConfig $config) {}

    public function getStubs(): array
    {
        return [];
    }
}
