<?php

namespace OpenInTech\PrestashopModuleGenerator;

use OpenInTech\PrestashopModuleGenerator\Exceptions\InvalidConfigException;
use OpenInTech\PrestashopModuleGenerator\Scaffold\MainScaffoldInterface;

class ScaffoldRegistry
{
    private array $scaffolds = [];

    public function __construct()
    {
        $this->scaffolds = config('prestashop-generator.scaffolds', []);
    }

    public function register(string $version, string $class): void
    {
        $this->scaffolds[$version] = $class;
    }

    public function getScaffold(string $version): string
    {
        if (! isset($this->scaffolds[$version])) {
            throw new InvalidConfigException("No scaffold registered for version: {$version}");
        }

        $class = $this->scaffolds[$version];

        if (! class_exists($class) || ! is_subclass_of($class, MainScaffoldInterface::class)) {
            throw new InvalidConfigException(
                "Scaffold class '{$class}' does not exist or does not implement MainScaffoldInterface"
            );
        }

        return $class;
    }

    public function getAvailableVersions(): array
    {
        return array_keys($this->scaffolds);
    }
}
