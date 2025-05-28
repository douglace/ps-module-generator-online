<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Views\Templates;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Hook implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $hooks = $this->query->getHooks();

        if (empty($hooks)) {
            return $stubs;
        }

        foreach ($hooks as $hook) {
            // Génération d'un template pour chaque hook
            $stubs[] = $this->getHookTemplateStub($hook);
        }

        return $stubs;
    }

    /**
     * Génère le stub pour le template d'un hook
     */
    public function getHookTemplateStub(array $hook): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getHookTemplateStubPath());
        $stub->setTo($this->getTemplatesPath());
        $stub->setName(Str::lower($hook['name']));
        $stub->setExt('tpl');
        $stub->setReplaces($this->getHookReplaces($hook));
        $stub->setConditions($this->getHookConditions($hook));
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Chemin vers le stub de template de hook
     */
    protected function getHookTemplateStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/templates/hook/hook-name.stub';
    }

    /**
     * Chemin de destination des templates
     */
    protected function getTemplatesPath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/views/templates/hook';
    }

    /**
     * Remplacements spécifiques aux hooks
     */
    protected function getHookReplaces(array $hook): array
    {
        $basicReplaces = $this->getBasicReplaces();
        $entity = null;

        // Si le hook est lié à une entité, récupérer ses informations
        if (isset($hook['displayEntity']) && $hook['displayEntity'] && !empty($hook['entityId'])) {
            $entity = $this->query->getEntityById($hook['entityId']);
        }

        $hookReplaces = [
            'HookName' => Str::ucfirst($hook['name']),
            'hookName' => Str::lower($hook['name']),
            'hookNameCamelCase' => Str::camel($hook['name']),
            'hookNameSnakeCase' => Str::snake($hook['name']),
            'isCustomHook' => isset($hook['isCustom']) ? $hook['isCustom'] : false,
            'hookDisplayName' => $this->generateHookDisplayName($hook['name']),
        ];

        // Ajouter les informations de l'entité si disponible
        if ($entity && !empty($entity)) {
            $hookReplaces = array_merge($hookReplaces, [
                'EntityName' => Str::ucfirst($entity['name']),
                'entityName' => Str::lower($entity['name']),
                'entityNameCamelCase' => Str::camel($entity['name']),
                'entityNameSnakeCase' => Str::snake($entity['name']),
                'entity_name' => Str::snake($entity['name']),
                'entityFields' => $this->generateEntityFields($entity),
                'entityFieldsDisplay' => $this->generateEntityFieldsDisplay($entity),
            ]);
        }

        return array_merge($basicReplaces, $hookReplaces);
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
     * Conditions pour les templates de hooks
     */
    protected function getHookConditions(array $hook): array
    {
        $entity = null;
        if (isset($hook['displayEntity']) && $hook['displayEntity'] && !empty($hook['entityId'])) {
            $entity = $this->query->getEntityById($hook['entityId']);
        }

        return [
            'isCustomHook' => isset($hook['isCustom']) ? $hook['isCustom'] : false,
            'hasEntity' => !empty($entity),
            'displayEntity' => isset($hook['displayEntity']) ? $hook['displayEntity'] : false,
            'hasImage' => $entity ? $this->hasImageField($entity) : false,
            'hasMultilang' => $entity ? $this->hasMultilangField($entity) : false,
            'hasPosition' => $entity ? $this->hasPositionField($entity) : false,
            'hasActive' => $entity ? $this->hasActiveField($entity) : false,
            'hasDescription' => $entity ? $this->hasDescriptionField($entity) : false,
            'hasTitle' => $entity ? $this->hasTitleField($entity) : false,
            'hasDate' => $entity ? $this->hasDateField($entity) : false,
            'isDisplayHook' => $this->isDisplayHook($hook['name']),
            'isActionHook' => $this->isActionHook($hook['name']),
        ];
    }

    /**
     * Génère un nom d'affichage pour le hook
     */
    protected function generateHookDisplayName(string $hookName): string
    {
        // Convertir camelCase en mots séparés
        $displayName = preg_replace('/([a-z])([A-Z])/', '$1 $2', $hookName);

        // Remplacer les préfixes courants
        $displayName = str_replace(['display', 'action'], ['Display', 'Action'], $displayName);

        return Str::title($displayName);
    }

    /**
     * Génère la liste des champs de l'entité pour l'affichage
     */
    protected function generateEntityFields(array $entity): string
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return '';
        }

        $fields = [];
        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] !== 'id') {
                $fields[] = "'" . $field['name'] . "'";
            }
        }

        return implode(', ', $fields);
    }

    /**
     * Génère l'affichage des champs pour les templates
     */
    protected function generateEntityFieldsDisplay(array $entity): string
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
            return '';
        }

        $display = '';
        foreach ($entity['fields'] as $field) {
            if (isset($field['name']) && $field['name'] !== 'id') {
                $fieldName = $field['name'];
                $fieldType = $field['type'] ?? 'string';

                $display .= "    <div class=\"hook-field-{$fieldName}\">\n";
                $display .= "        <span class=\"field-label\">" . Str::title(str_replace('_', ' ', $fieldName)) . ":</span>\n";

                if ($fieldType === 'text') {
                    $display .= "        <span class=\"field-value\">{{\$entity.{$fieldName}|nl2br nofilter}}</span>\n";
                } elseif ($fieldType === 'date') {
                    $display .= "        <span class=\"field-value\">{{\$entity.{$fieldName}|date_format:'%d/%m/%Y'}}</span>\n";
                } elseif ($fieldType === 'boolean') {
                    $display .= "        <span class=\"field-value\">{{if \$entity.{$fieldName}}}Oui{{else}}Non{{/if}}</span>\n";
                } else {
                    $display .= "        <span class=\"field-value\">{{\$entity.{$fieldName}}}</span>\n";
                }

                $display .= "    </div>\n";
            }
        }

        return $display;
    }

    /**
     * Détermine si c'est un hook d'affichage
     */
    protected function isDisplayHook(string $hookName): bool
    {
        return str_starts_with(strtolower($hookName), 'display');
    }

    /**
     * Détermine si c'est un hook d'action
     */
    protected function isActionHook(string $hookName): bool
    {
        return str_starts_with(strtolower($hookName), 'action');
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

    /**
     * Vérifie si l'entité a un champ description
     */
    protected function hasDescriptionField(array $entity): bool
    {
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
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
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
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
        if (!isset($entity['fields']) || !is_array($entity['fields'])) {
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
