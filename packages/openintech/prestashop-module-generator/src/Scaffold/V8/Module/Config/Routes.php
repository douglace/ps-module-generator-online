<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Module\Config;

use Illuminate\Support\Str;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Stub;

class Routes implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStub(): Stub
    {
        $stub = new Stub;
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
        $stub = new Stub;
        $stub->setFrom($this->getEntityStubPath());
        $stub->setTo($this->getModulePath().'/routes');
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

        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            if (! isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || ! isset($entity['name'])) {
                continue;
            }

            $moduleName = Str::lower($this->config->getModuleName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $entityName = Str::lower($entity['name']);
            $entityNamePlural = Str::plural($entityName);
            $entityNameSingular = Str::singular($entityNamePlural);
            $entityNameCamelCase = Str::camel($entityName);
            $entityNameSnakeCase = Str::snake($entityName);
            $EntityName = Str::ucfirst($entity['name']);
            $controllerName = Str::ucfirst($controller['name']);
            $AuthorName = Str::ucfirst($this->config->getAuthorName());

            $stubs[] = $this->getEntityStub(
                $entityName,
                [
                    'moduleName' => $moduleName,
                    'ModuleName' => $ModuleName,
                    'entityName' => $entityName,
                    'EntityName' => $EntityName,
                    'entityNamePlural' => $entityNamePlural,
                    'entityNameSingular' => $entityNameSingular,
                    'entityNameCamelCase' => $entityNameCamelCase,
                    'entity_name' => $entityNameSnakeCase,
                    'ControllerName' => $controllerName,
                    'AuthorName' => $AuthorName,
                ],
                [
                    'hasIndexAction' => true,
                    'hasSearchAction' => true,
                    'hasCreateAction' => true,
                    'hasEditAction' => true,
                    'hasDeleteAction' => true,
                    'hasDeleteImageAction' => true,
                    'hasDeleteBulkAction' => true,
                    'hasToggleAction' => true,
                    'hasBulkStatusDisableAction' => true,
                    'hasBulkStatusEnableAction' => true,
                    'hasBulkPositionAction' => true,
                    'hasExportAction' => true,
                ],
                true
            );
        }

        return $stubs;
    }

    public function getStubPath(): string
    {
        return $this->config->getStubPath().'config/routes.stub';
    }

    public function getEntityStubPath(): string
    {
        return $this->config->getStubPath().'config/routes/entity.stub';
    }

    public function getModulePath(): string
    {
        return $this->config->getModulePath().'/config';
    }

    public function getName(): string
    {
        return 'routes';
    }

    public function getEntityName(): string
    {
        return 'entity';
    }

    public function getReplaces(): array
    {
        return [
            'routes' => $this->buildRoutes(),
        ];
    }

    public function getConditions(): array
    {
        return [];
    }

    public function getEntityConditions(): array
    {
        return [];
    }

    public function canGenerate(): bool
    {
        return $this->config->hasAdminController();
    }

    private function buildRoutes(): string
    {
        if (! $this->config->hasAdminController()) {
            return '';
        }

        $routes = '';
        $controllers = $this->config->getAdminControllers();

        foreach ($controllers as $controller) {
            $moduleName = Str::lower($this->config->getModuleName());
            $ModuleName = Str::ucfirst($this->config->getModuleName());
            $AuthorName = Str::ucfirst($this->config->getAuthorName());
            $controllerName = Str::ucfirst($controller['name']);

            // Gérer les contrôleurs de configuration
            if (isset($controller['isConfigController']) && $controller['isConfigController']) {
                // Ajouter un saut de ligne si ce n'est pas le premier route
                if (! empty($routes)) {
                    $routes .= "\n\n";
                }

                $controllerNameLower = Str::lower($controllerName);

                $routes .= "{$moduleName}_{$controllerNameLower}_configuration_form:\n";
                $routes .= "  path: /{$moduleName}/configuration\n";
                $routes .= "  methods: [GET, POST]\n";
                $routes .= "  defaults:\n";
                $routes .= "    _controller: '{$AuthorName}\\{$ModuleName}\\Controller\\{$controllerName}::indexAction'\n";
                $routes .= "    # Needed to work with tab system\n";
                $routes .= "    _legacy_controller: {$controllerName}\n";
                $routes .= "    _legacy_link: {$controllerName}";

                if (isset($controller['configFields']) && $this->hasImage($controller['configFields'])) {
                    $routes .= "\n\n";
                    $routes .= "{$moduleName}_{$controllerNameLower}_configuration_delete_image:\n";
                    $routes .= "  path: /{$moduleName}/{imageName}/delete/image\n";
                    $routes .= "  methods: [POST]\n";
                    $routes .= "  defaults:\n";
                    $routes .= "    _controller: '{$AuthorName}\\{$ModuleName}\\Controller\\{$controllerName}::deleteImageAction'\n";
                    $routes .= "    # Needed to work with tab system\n";
                    $routes .= "    _legacy_controller: {$controllerName}\n";
                    $routes .= "    _legacy_link: {$controllerName}\n";
                    $routes .= "  requirements:\n";
                    $routes .= "    imageName: '.+'";
                }

                continue;
            }

            // Gérer les contrôleurs liés aux entités
            if (! isset($controller['entityId'])) {
                continue;
            }

            $entity = $this->config->getEntityById($controller['entityId']);

            if (empty($entity) || ! isset($entity['name'])) {
                continue;
            }

            $entityName = Str::lower($entity['name']);

            // Ajouter un saut de ligne si ce n'est pas le premier route
            if (! empty($routes)) {
                $routes .= "\n\n";
            }

            $routes .= "$entityName:\n";
            $routes .= "  resource: \"routes/$entityName.yml\"\n";
            $routes .= "  prefix: \"/$moduleName/$entityName\"";
        }

        return $routes;
    }

    public function hasImage(array $fields)
    {

        foreach ($fields as $field) {
            if ($field['type'] === 'image') {
                return true;
            }
        }

        return false;
    }
}
