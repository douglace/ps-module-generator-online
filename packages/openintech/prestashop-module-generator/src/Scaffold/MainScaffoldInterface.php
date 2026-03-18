<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold;

use OpenInTech\PrestashopModuleGenerator\Stub;

interface MainScaffoldInterface
{
    /**
     * @return Stub[]
     */
    public function handle(): array;
}
