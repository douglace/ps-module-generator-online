<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Views\Templates\Front;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

class Front implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $frontControllers = $this->config->getFrontControllers();

        if (empty($frontControllers)) {
            return $stubs;
        }

        foreach ($frontControllers as $controller) {
            if ($controller['linkedToEntity'] && ! empty($controller['entityId'])) {
                // Vérifier si le controller est lié à une entité
                if (! isset($controller['linkedToEntity']) || ! $controller['linkedToEntity']) {
                    continue;
                }

                if (! isset($controller['entityId']) || empty($controller['entityId'])) {
                    continue;
                }

                // Récupérer l'entité liée
                $entity = $this->config->getEntityById($controller['entityId']);
                if (empty($entity) || ! isset($entity['name'])) {
                    continue;
                }

                // Génération du template de détail (entity.stub)
                $stubs[] = $this->getEntityDetailStub($entity, $controller);

                // Génération du template de liste (entities.stub)
                $stubs[] = $this->getEntityListStub($entity, $controller);
            } else {
                // Si le contrôleur n'est lié à aucune entité, générer controller.stub
                $stubs[] = $this->getBasicControllerStub($controller);
            }
        }

        return $stubs;
    }

    /**
     * Génère le stub pour le template de détail d'entité (page de détail)
     */
    public function getEntityDetailStub(array $entity, array $controller): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getEntityDetailStubPath());
        $stub->setTo($this->getTemplatesPath());
        $stub->setName(Str::lower($entity['name']));
        $stub->setExt('tpl');
        $stub->setReplaces($this->getEntityReplaces($entity, $controller));
        $stub->setConditions($this->getEntityConditions($entity));
        $stub->setCanGenerate(true);

        return $stub;
    }

    /**
     * Génère le stub pour le template de liste d'entités (page de liste)
     */
    public function getEntityListStub(array $entity, array $controller): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getEntityListStubPath());
        $stub->setTo($this->getTemplatesPath());
        $stub->setName(Str::plural(Str::lower($entity['name'])));
        $stub->setExt('tpl');
        $stub->setReplaces($this->getEntityReplaces($entity, $controller));
        $stub->setConditions($this->getEntityConditions($entity));
        $stub->setCanGenerate(true);

        return $stub;
    }

    /**
     * Génère le stub pour le template de contrôleur basique (non lié à une entité)
     */
    public function getBasicControllerStub(array $controller): Stub
    {
        $stub = new Stub;
        $stub->setFrom($this->getBasicControllerStubPath());
        $stub->setTo($this->getTemplatesPath());
        $stub->setName(Str::lower($controller['name']));
        $stub->setExt('tpl');
        $stub->setReplaces($this->getBasicControllerReplaces($controller));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    /**
     * Chemin vers le stub de contrôleur basique
     */
    protected function getBasicControllerStubPath(): string
    {
        return $this->config->getStubPath().'views/templates/front/controller.stub';
    }

    /**
     * Remplacements pour les contrôleurs basiques
     */
    protected function getBasicControllerReplaces(array $controller): array
    {
        $basicReplaces = $this->getBasicReplaces();

        return array_merge($basicReplaces, [
            'ControllerName' => Str::ucfirst($controller['name']),
            'controllerName' => Str::lower($controller['name']),
            'controllerNameCamelCase' => Str::camel($controller['name']),
        ]);
    }

    /**
     * Chemin vers le stub de détail d'entité
     */
    protected function getEntityDetailStubPath(): string
    {
        return $this->config->getStubPath().'views/templates/front/entity.stub';
    }

    /**
     * Chemin vers le stub de liste d'entités
     */
    protected function getEntityListStubPath(): string
    {
        return $this->config->getStubPath().'views/templates/front/entities.stub';
    }

    /**
     * Chemin de destination des templates
     */
    protected function getTemplatesPath(): string
    {
        return $this->config->getModulePath().'/views/templates/front';
    }

    /**
     * Remplacements spécifiques aux entités et controllers
     */
    protected function getEntityReplaces(array $entity, array $controller): array
    {
        $basicReplaces = $this->getBasicReplaces();

        return array_merge($basicReplaces, [
            'EntityName' => Str::ucfirst($entity['name']),
            'entityName' => Str::lower($entity['name']),
            'entityNameCamelCase' => Str::camel($entity['name']),
            'entityNameSnakeCase' => Str::snake($entity['name']),
            'entityNameLower' => Str::lower($entity['name']),
            'entityNamePlural' => Str::plural(Str::lower($entity['name'])),
            'entity_name' => Str::snake($entity['name']),
            'ControllerName' => Str::ucfirst($controller['name']),
            'controllerName' => Str::lower($controller['name']),
            'controllerNameCamelCase' => Str::camel($controller['name']),
            'entityFields' => $this->generateEntityFields($entity),
            'entityFieldsDisplay' => $this->generateEntityFieldsDisplay($entity),
        ]);
    }

    /**
     * Remplacements de base pour tous les fichiers
     */
    protected function getBasicReplaces(): array
    {
        return [
            'AuthorName' => Str::ucfirst($this->config->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->config->getModuleName()),
            'moduleName' => Str::lower($this->config->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->config->getModuleName()),
        ];
    }

    /**
     * Conditions pour les templates front
     */
    protected function getEntityConditions(array $entity): array
    {
        return [
            'hasImage' => $this->hasImageField($entity),
            'notHasImage' => ! $this->hasImageField($entity),
            'hasMultilang' => $this->hasMultilangField($entity),
            'hasPosition' => $this->hasPositionField($entity),
            'hasActive' => $this->hasActiveField($entity),
            'hasDescription' => $this->hasDescriptionField($entity),
            'hasTitle' => $this->hasTitleField($entity),
            'notHasTitle' => ! $this->hasTitleField($entity),
            'hasDate' => $this->hasDateField($entity),
        ];
    }

    /**
     * Génère la liste des champs de l'entité pour l'affichage
     */
    protected function generateEntityFields(array $entity): string
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
            return '';
        }

        $fields = [];
        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] !== 'id') {
                $fields[] = "'".$field['name']."'";
            }
        }

        return implode(', ', $fields);
    }

    /**
     * Génère l'affichage des champs pour les templates
     */
    protected function generateEntityFieldsDisplay(array $entity): string
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
            return '';
        }

        $varName = Str::snake($entity['name']);
        $display = '';
        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] !== 'id') {
                $fieldName = $field['name'];
                $fieldType = $field['type'] ?? 'string';
                $label = Str::title(str_replace('_', ' ', $fieldName));

                $display .= "          <div class=\"field-{$fieldName} mb-3\">\n";
                $display .= "            <strong>{$label}:</strong>\n";

                if ($fieldType === 'html' || $fieldType === 'text') {
                    $display .= "            <div class=\"content\">{\${$varName}.{$fieldName} nofilter}</div>\n";
                } elseif ($fieldType === 'date') {
                    $display .= "            <div class=\"content\">{\${$varName}.{$fieldName}|date_format:'%d/%m/%Y'}</div>\n";
                } elseif ($fieldType === 'boolean') {
                    $display .= "            <div class=\"content\">{if \${$varName}.{$fieldName}}{l s='Yes' mod='{$this->config->getModuleName()}'}{else}{l s='No' mod='{$this->config->getModuleName()}'}{/if}</div>\n";
                } else {
                    $display .= "            <div class=\"content\">{\${$varName}.{$fieldName}|escape:'htmlall':'UTF-8'}</div>\n";
                }

                $display .= "          </div>\n\n";
            }
        }

        return $display;
    }

    private function hasImageField(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'image') {
                return true;
            }
        }

        return isset($entity['hasMainImage']) && $entity['hasMainImage'];
    }

    /**
     * Vérifie si l'entité a des champs multilingues
     */
    protected function hasMultilangField(array $entity): bool
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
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
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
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
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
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

    /**
     * Vérifie si l'entité a un champ description
     */
    protected function hasDescriptionField(array $entity): bool
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && (
                str_contains(strtolower($field['name']), 'description') ||
                str_contains(strtolower($field['name']), 'content') ||
                $field['name'] === 'description'
            )) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si l'entité a un champ titre
     */
    protected function hasTitleField(array $entity): bool
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && (
                $field['name'] === 'title' ||
                $field['name'] === 'name' ||
                str_contains(strtolower($field['name']), 'title')
            )) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie si l'entité a un champ date
     */
    protected function hasDateField(array $entity): bool
    {
        if (! isset($entity['fields']) || ! is_array($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'date') {
                return true;
            }
        }

        return false;
    }
}
