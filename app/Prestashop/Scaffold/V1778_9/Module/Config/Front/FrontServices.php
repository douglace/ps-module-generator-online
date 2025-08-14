<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config\Front;

use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Stub;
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
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/common.stub';
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/front/services.stub';
    }

    public function getEntityStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/front/entity.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/config';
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

        $controllers = $this->query->getFrontControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->query->getEntityById($controller['entityId']);

            if (empty($entity) || !isset($entity['name'])) {
                continue;
            }

            $moduleName = Str::lower($this->query->getModuleName());
            $ModuleName = Str::ucfirst($this->query->getModuleName());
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

        $entities = $this->query->getEntities();
        $moduleName = Str::lower($this->query->getModuleName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $AuthorName = Str::ucfirst($this->query->getAuthorName());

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
        $features = $this->query->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                return true;
            }
        }

        return false;
    }

    public function canGenerate(): bool
    {
        return true;
    }

    private function buildEntities(): string
    {
        if (!$this->query->hasFrontControllers()) {
            return "";
        }

        $entities = "";
        $controllers = $this->query->getFrontControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId']) || empty($controller['entityId'])) {
                continue;
            }

            $entity = $this->query->getEntityById($controller['entityId']);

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
