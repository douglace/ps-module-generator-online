<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\Module\Src;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\V1778_9\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

class Hook implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());

        return $stub;
    }

    public function getAbstractHookStub(): Stub
    {
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        $stub = new Stub;
        $stub->setFrom($this->getAbstractHookStubPath());
        $stub->setTo($this->getModulePath().'/Hook');
        $stub->setName('AbstractHook');
        $stub->setExt('php');
        $stub->setReplaces([
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
        ]);
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate(true);

        return $stub;
    }

    public function getHookStub(
        string $hookName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub;
        $stub->setFrom($this->getHookStubPath());
        $stub->setTo($this->getModulePath().'/Hook');
        $stub->setName($hookName);
        $stub->setExt('php');
        $stub->setReplaces($replaces);
        $stub->setConditions($conditions);
        $stub->setCanGenerate($canGenerate);

        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [];

        // Générer AbstractHook et HookDispatcher seulement s'il y a des hooks ou des features
        if ($this->config->hasHooks() || $this->config->hasFeatures()) {
            $stubs[] = $this->getStub();
            $stubs[] = $this->getAbstractHookStub();
        }

        $hooks = $this->config->getHooks();
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        foreach ($hooks as $hook) {
            $HookName = Str::ucfirst($hook['name']);
            $stubs[] = $this->getHookStub(
                $HookName,
                [
                    'HookName' => $HookName,
                    'ModuleName' => $ModuleName,
                    'AuthorName' => $AuthorName,
                ],
                [],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath().'src/HookDispatcher.stub';
    }

    public function getAbstractHookStubPath(): string
    {
        return $this->config->getStubPath().'src/Hook/AbstractHook.stub';
    }

    public function getHookStubPath(): string
    {
        return $this->config->getStubPath().'src/Hook/HookName.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath().'/src';
    }

    public function getName(): string
    {
        return 'HookDispatcher';
    }

    public function getHookName(): string
    {
        return 'hook';
    }

    public function getReplaces(): array
    {
        $hooks = $this->config->getHooks();

        $useHooks = '';
        $hooksClasses = '';
        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());

        if (! empty($hooks)) {
            foreach ($hooks as $hook) {
                $HookName = Str::ucfirst($hook['name']);
                $useHooks .= <<<EOT
                use $AuthorName\\$ModuleName\Hook\\$HookName;

                EOT;

                $hooksClasses .= sprintf("    %s::class,\n", $HookName);
            }
        }

        return [
            'useHooks' => $useHooks,
            'hooksClasses' => $hooksClasses,
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
        ];
    }

    public function getConditions(): array
    {
        return [
            'hasCustomProduct' => $this->hasCustomProduct(),
        ];
    }

    public function getHookConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return true;
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product" et des champs non-vides
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (
                isset($feature['pageType']) && $feature['pageType'] === 'product'
                && ! empty($feature['fields'])
            ) {
                return true;
            }
        }

        return false;
    }

    private function buildHooks(): string
    {
        return '';
    }
}
