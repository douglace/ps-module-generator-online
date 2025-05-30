<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Config\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Query\Query;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class AdminServices implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getName());
        $stub->setExt('yml');
        $stub->setReplaces($this->getReplaces());
        $stub->setConditions($this->getConditions());
        $stub->setCanGenerate($this->canGenerate());
        return $stub;
    }

    public function getEntityStub(
        string $entityName,
        array $replaces = [],
        array $conditions = [],
        bool $canGenerate = true
    ): Stub {
        $stub = new Stub();
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath());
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
        ];


        $controllers = $this->query->getAdminControllers();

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
            $authorName = $this->query->getAuthorName();
            $AuthorName = Str::ucfirst($authorName);

            // Déterminer les conditions en fonction des champs de l'entité
            $hasPosition = $this->entityHasField($entity, 'position');
            $canActive = $this->entityHasField($entity, 'active');
            $useLang = $this->entityUsesLang($entity);

            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                    'AuthorName' => $AuthorName,
                ],
                [
                    'hasImage' => true,
                    'hasPosition' => $hasPosition,
                    'canActive' => $canActive,
                    'useLang' => $useLang,
                    'hasController' => true,
                ],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/admin/services.stub';
    }

    public function getEntityStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/config/admin/entity.stub';
    }

    public function getModulePath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/config/admin';
    }

    public function getName(): string
    {
        return 'services';
    }

    public function getEntityName(): string
    {
        return 'entity';
    }

    public function getReplaces(): array
    {
        $AuthorName = Str::ucfirst($this->query->getAuthorName());
        $ModuleName = Str::ucfirst($this->query->getModuleName());
        $authorName = Str::lower($this->query->getAuthorName());
        $moduleName = Str::lower($this->query->getModuleName());

        return [
            "entities" => $this->buildEntities(),
            'AuthorName' => $AuthorName,
            'ModuleName' => $ModuleName,
            'authorName' => $authorName,
            'moduleName' => $moduleName,
        ];
    }

    public function getConditions(): array
    {
        return [
            'hasCustomProduct' => $this->hasCustomProduct(),
            'useCustomProductLang' => $this->hasCustomProductLang(),
        ];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return true;
    }

    private function buildEntities(): string
    {
        if (!$this->query->hasAdminController()) {
            return "";
        }

        $entities = "";
        $controllers = $this->query->getAdminControllers();

        foreach ($controllers as $controller) {
            if (!isset($controller['entityId'])) {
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

    /**
     * Vérifie s'il y a des champs multilingues dans les features avec pageType = "product"
     *
     * @return bool
     */
    private function hasCustomProductLang(): bool
    {
        $features = $this->query->getFeatures();

        foreach ($features as $feature) {
            if (isset($feature['pageType']) && $feature['pageType'] === 'product') {
                if (isset($feature['fields']) && is_array($feature['fields'])) {
                    foreach ($feature['fields'] as $field) {
                        if (isset($field['isLangField']) && $field['isLangField'] === true) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Vérifie si une entité utilise des champs multilingues
     *
     * @param array $entity
     * @return bool
     */
    private function entityUsesLang(array $entity): bool
    {
        // Vérifier le flag global isMultilang de l'entité
        if (isset($entity['isMultilang']) && $entity['isMultilang'] === true) {
            return true;
        }

        // Vérifier si des champs spécifiques sont multilingues
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['isMultilang']) && $field['isMultilang'] === true) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si une entité contient un champ spécifique
     *
     * @param array $entity
     * @param string $fieldName
     * @return bool
     */
    private function entityHasField(array $entity, string $fieldName): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] === $fieldName) {
                return true;
            }
        }

        return false;
    }
}
