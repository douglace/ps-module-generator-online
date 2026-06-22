<?php

namespace OpenInTech\PrestashopModuleGenerator;

use Binafy\LaravelStub\Facades\LaravelStub;
use OpenInTech\PrestashopModuleGenerator\Exceptions\GenerationException;
use OpenInTech\PrestashopModuleGenerator\Scaffold\MainScaffoldInterface;

class Builder
{
    public function __construct(
        private ModuleConfig $config,
        private ScaffoldRegistry $registry
    ) {}

    public function build(): void
    {
        $modulePath = $this->config->getModulePath();

        if (! is_dir($modulePath)) {
            if (! mkdir($modulePath, 0775, true) && ! is_dir($modulePath)) {
                throw new GenerationException("Cannot create module directory: {$modulePath}");
            }
        }

        $class = $this->registry->getScaffold($this->config->getVersion());

        /** @var MainScaffoldInterface $instance */
        $instance = new $class($this->config);

        $stubs = $instance->handle();

        foreach ($stubs as $stub) {
            if ($stub->canGenerate()) {
                $this->buildFile($stub);
            }
        }
    }

    private function buildFile(Stub $stub): void
    {
        $directory = $stub->getTo();

        if (! is_dir($directory)) {
            if (! mkdir($directory, 0775, true) && ! is_dir($directory)) {
                throw new GenerationException("Cannot create directory: {$directory}");
            }
        }

        try {
            LaravelStub::from($stub->getFrom())
                ->to($stub->getTo())
                ->name($stub->getName())
                ->ext($stub->getExt())
                ->replaces($stub->getReplaces())
                ->conditions($stub->getConditions())
                ->generate();
        } catch (\Exception $e) {
            throw new GenerationException(
                "Failed to generate file '{$stub->getName()}': {$e->getMessage()}",
                0,
                $e
            );
        }
    }
}
