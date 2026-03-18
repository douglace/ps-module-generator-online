<?php

namespace OpenInTech\PrestashopModuleGenerator;

class GenerationResult
{
    public function __construct(
        public readonly string $modulePath,
        public readonly string $zipPath,
        public readonly string $moduleName,
    ) {}
}
