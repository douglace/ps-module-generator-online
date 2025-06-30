<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Src;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Hook implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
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
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        $stub = new Stub();
        $stub->setFrom($this->getAbstractHookStubPath());
        $stub->setTo($this->getModulePath() . "/Hook");
        $stub->setName("AbstractHook");
        $stub->setExt('php');
        $stub->setReplaces([
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName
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
        $stub = new Stub();
        $stub->setFrom($this->getHookStubPath());
        $stub->setTo($this->getModulePath() . "/Hook");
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
        if ($this->hasHooks() || $this->hasFeatures()) {
            $stubs[] = $this->getStub();
            $stubs[] = $this->getAbstractHookStub();
        }

        $hooks = $this->query->getHooks();
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        foreach ($hooks as $hook) {
            $HookName = Str::ucfirst($hook['name']);
            $stubs[] = $this->getHookStub(
                $HookName,
                [
                    'HookName' => $HookName,
                    'ModuleName' => $ModuleName,
                    'AuthorName' => $AuthorName
                ],
                [],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/HookDispatcher.stub';
    }

    public function getAbstractHookStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Hook/AbstractHook.stub';
    }

    public function getHookStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/src/Hook/HookName.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/src';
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
        $hooks = $this->query->getHooks();

        $useHooks = "";
        $hooksClasses = "";
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());

        if (!empty($hooks)) {
            foreach ($hooks as $hook) {
                $HookName = Str::ucfirst($hook['name']);
                $useHooks .= <<<EOT
                use $AuthorName\\$ModuleName\Hook\\$HookName;

                EOT;

                $hooksClasses .= sprintf("    %s::class,\n", $HookName);
            }
        }



        return [
            "useHooks" => $useHooks,
            "hooksClasses" => $hooksClasses,
            "AuthorName" => $AuthorName,
            "ModuleName" => $ModuleName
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
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->query->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie s'il y a au moins un hook dans la requête
     */
    private function hasHooks(): bool
    {
        $hooks = $this->query->getHooks();
        return !empty($hooks);
    }

    /**
     * Vérifie s'il y a au moins une feature dans la requête
     */
    private function hasFeatures(): bool
    {
        $features = $this->query->getFeatures();
        return !empty($features);
    }

    private function buildHooks(): string
    {
        return "";
    }
}
