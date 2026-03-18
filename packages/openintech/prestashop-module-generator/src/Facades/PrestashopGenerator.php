<?php

namespace OpenInTech\PrestashopModuleGenerator\Facades;

use Illuminate\Support\Facades\Facade;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;

/**
 * @method static \OpenInTech\PrestashopModuleGenerator\GenerationResult generate(\OpenInTech\PrestashopModuleGenerator\ModuleConfig $config)
 * @method static \OpenInTech\PrestashopModuleGenerator\GenerationResult generateFromArray(array $data, array $overrideConfig = [])
 * @method static \OpenInTech\PrestashopModuleGenerator\GenerationResult generateFromJsonFile(string $path, array $overrideConfig = [])
 *
 * @see \OpenInTech\PrestashopModuleGenerator\ModuleGenerator
 */
class PrestashopGenerator extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ModuleGenerator::class;
    }
}
