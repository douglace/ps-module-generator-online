<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9;

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;

trait ModuleTrait
{
    public function __construct(protected ModuleConfig $config) {}

    public function getStubs(): array
    {
        return [];
    }
}
