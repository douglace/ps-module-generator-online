<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Admin;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Grid implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $entities = $this->query->getEntities();

        if (empty($entities)) {
            return $stubs;
        }

        foreach ($entities as $entity) {
            // Génération du template de grille pour chaque entité
            $stubs[] = $this->getEntityGridStub($entity);
        }

        return $stubs;
    }

    /**
     * Génère le stub pour le template de grille d'entité
     */
    public function getEntityGridStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getEntityGridStubPath());
        $stub->setTo($this->getTemplatesPath());
        $stub->setName(Str::lower($entity['name']) . '.grid.html');
        $stub->setExt('twig');
        $stub->setReplaces($this->getEntityReplaces($entity));
        $stub->setConditions($this->getGridConditions($entity));
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Chemin vers le stub de grille d'entité
     */
    protected function getEntityGridStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/templates/admin/entity.grid.html.stub';
    }

    /**
     * Chemin de destination des templates
     */
    protected function getTemplatesPath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/views/templates/admin';
    }

    /**
     * Remplacements spécifiques aux entités pour les grilles
     */
    protected function getEntityReplaces(array $entity): array
    {
        $basicReplaces = $this->getBasicReplaces();

        return array_merge($basicReplaces, [
            'EntityName' => Str::ucfirst($entity['name']),
            'entityName' => Str::lower($entity['name']), // Pour les noms de fichiers et routes
            'entityNameCamelCase' => Str::camel($entity['name']),
            'entityNameSnakeCase' => Str::snake($entity['name']),
            'entityNameLower' => Str::lower($entity['name']),
            'entity_name' => Str::snake($entity['name']),
        ]);
    }

    /**
     * Remplacements de base pour tous les fichiers
     */
    protected function getBasicReplaces(): array
    {
        return [
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'moduleName' => Str::lower($this->query->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->query->getModuleName()),
        ];
    }

    /**
     * Conditions pour les templates de grille
     */
    protected function getGridConditions(array $entity): array
    {
        return [
            'hasImage' => $this->hasImageField($entity),
            'hasMultilang' => $this->hasMultilangField($entity),
            'hasPosition' => $this->hasPositionField($entity),
            'hasActive' => $this->hasActiveField($entity),
            'hasGrid' => true, // Toujours vrai pour les grilles
        ];
    }

    /**
     * Vérifie si l'entité a un champ image
     */
    protected function hasImageField(array $entity): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['type']) && in_array($field['type'], ['image', 'file'])) {
                return true;
            }
            if (isset($field['name']) && (
                str_contains(strtolower($field['name']), 'image') ||
                str_contains(strtolower($field['name']), 'photo') ||
                str_contains(strtolower($field['name']), 'picture') ||
                str_contains(strtolower($field['name']), 'cover') ||
                str_contains(strtolower($field['name']), 'logo')
            )) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si l'entité a des champs multilingues
     */
    protected function hasMultilangField(array $entity): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['isMultilang']) && $field['isMultilang']) {
                return true;
            }
        }

        return isset($entity['isMultilang']) && $entity['isMultilang'];
    }

    /**
     * Vérifie si l'entité a un champ position
     */
    protected function hasPositionField(array $entity): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] === 'position') {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si l'entité a un champ active
     */
    protected function hasActiveField(array $entity): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (
                isset($field['name']) && $field['name'] === 'active' &&
                isset($field['type']) && $field['type'] === 'boolean'
            ) {
                return true;
            }
        }

        return false;
    }
}
