<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Config\Front;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class FrontServices implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath() . '/front');
        $stub->setName($this->getName());
        $stub->setExt('yml');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions([]);
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getCommonStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getCommonStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName('common');
        $stub->setExt('yml');
        $stub->setReplaces($this->getCommonReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getCommonStubPath(): string
    {
        return $this->config->getStubPath() . 'config/common.stub';
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath() . 'config/front/services.stub';
    }

    public function getEntityStubPath(): string
    {
        return $this->config->getStubPath() . 'config/front/entity.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath() . '/config';
    }

    public function getName(): string
    {
        return 'services';
    }

    public function getEntityStub(
        string $entityName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub();
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath() . '/front');
        $stub->setName($entityName);
        $stub->setExt('yml');
        $stub->setReplaces($replaces);
        $stub->setConditions($conditions);
        $stub->setCanGenerate($canGenerate);
        return $stub;
    }

    public function getStubs(): array
    {
        $stubs = [
            $this->getStub(),
            $this->getCommonStub(),
        ];

        $controllers = $this->config->getFrontControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $moduleName = Str::lower($this->config->getModuleName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $entityName = Str::lower($entity['name']);
            $EntityName = Str::ucfirst($entity['name']);

            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                    'frontServices' => ""
                ],
                [
                    'hasImage' => false,
                    'hasPosition' => false,
                    'canActive' => false,
                ],
                true
            );
        }

        return $stubs;
    }

    public function getReplaces(): array
    {
        return [
            'entities' => $this->buildEntities(),
            'frontServices' => ""
        ];
    }

    public function getCommonReplaces(): array
    {
        $repositories = "";

        $entities = $this->config->getEntities();
        $moduleName = Str::lower($this->config->getModuleName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $AuthorName = Str::ucfirst($this->config->getAuthorName());

        foreach ($entities as $entity) {
            $entityName = Str::lower($entity['name']);
            $EntityName = Str::ucfirst($entity['name']);
            $EntityNameRepository = $EntityName . 'Repository';

            if (!empty($repositories)) {
                $repositories .= "\n  ";
            }
            $EntityNameTable = $ModuleName . $EntityName;
            $repositories .= <<<EOT
$moduleName.$entityName.repository:
    class: $AuthorName\\$ModuleName\\Repository\\$EntityNameRepository
    public: true
    factory: [ '@doctrine.orm.default_entity_manager', getRepository ]
    arguments:
      - $AuthorName\\$ModuleName\\Entity\\$EntityNameTable
EOT;
        }

        return [
            'repositories' => $repositories
        ];
    }

    public function getConditions(): array
    {
        return [
            'hasCustomProduct' => $this->hasCustomProduct(),
        ];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    /**
     * Vérifie s'il y a au moins un feature avec pageType = "product"
     *
     * @return bool
     */
    private function hasCustomProduct(): bool
    {
        $features = $this->config->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    public function canGenerate(): bool
    {
        return $this->config->hasFrontControllers()
            || !empty($this->config->getEntities())
            || !empty($this->config->getFeatures());
    }

    private function buildEntities(): string
    {
        if (!$this->config->hasFrontControllers()) {
            return "";
        }

        $entities = "";
        $controllers = $this->config->getFrontControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId']) || empty($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $entityName = Str::lower($entity['name']);

            // Ajouter un saut de ligne si ce n'est pas le premier import
            if (!empty($entities)) {
                $entities .= "\n";
                $entities .= "  - { resource: ./$entityName.yml }";
            } else {
                $entities .= "- { resource: ./" . $entityName . ".yml}";
            }
        }

        return $entities;
    }
}
