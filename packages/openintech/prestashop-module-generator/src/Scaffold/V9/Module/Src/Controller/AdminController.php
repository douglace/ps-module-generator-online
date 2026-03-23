<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\Controller;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class AdminController implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];
        $adminControllers = $this->config->getAdminControllers();

        if (empty($adminControllers)) {
            return $stubs;
        }

        foreach ($adminControllers as $controller) {
            $stubs[] = $this->getAdminControllerStub($controller);
        }

        return $stubs;
    }

    public function getAdminControllerStub(array $controller): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getStubPath());
        $stub->setTo($this->getModulePath());
        $stub->setName($this->getControllerName($controller));
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($controller));
        $stub->setConditions($this->getConditions($controller));
        $stub->setCanGenerate(true);

        return $stub;
    }

    protected function getStubPath(): string
    {
        return $this->config->getStubPath() . 'src/Controller/AdminControllerName.stub';
    }

    protected function getModulePath(): string
    {
        return $this->config->getModulePath() . '/src/Controller';
    }

    protected function getControllerName(array $controller): string
    {
        return Str::ucfirst($controller['name']);
    }

    protected function getReplaces(array $controller): array
    {
        $authorName = Str::ucfirst($this->config->getAuthorName());
        $moduleName = Str::ucfirst($this->config->getModuleName());
        $ControllerName = $this->getControllerName($controller);
        $entityName = '';
        $entityNameLower = '';
        $entityNamePlural = '';
        $entityNameSnakeCase = '';
        $exportFields = '';
        $exportFieldsContent = '';

        // Si le controller est lié à une entité, récupérer les infos de cette entité
        if (!empty($controller['linkedToEntity']) && !empty($controller['entityId'])) {
            $entity = $this->config->getEntityById($controller['entityId']);

            if (!empty($entity)) {
                $entityName = Str::ucfirst($entity['name']);
                $entityNameLower = Str::camel($entity['name']);
                $entityNamePlural = Str::plural($entityNameLower);
                $entityNameSnakeCase = Str::snake($entity['name']);

                // Génération des champs d'export
                $exportFields = $this->generateExportFields($entity);
                $exportFieldsContent = $this->generateExportFieldsContent($entity);
            }
        }

        $moduleNameLower = Str::camel($this->config->getModuleName());
        $controllerNameLower = Str::lower($ControllerName);

        return [
            'authorName' => Str::lower($this->config->getAuthorName()),
            'AuthorName' => $authorName,
            'moduleName' => Str::lower($moduleName),
            'ControllerName' => $ControllerName,
            'ModuleName' => $moduleName,
            'moduleNameLower' => $moduleNameLower,
            'controllerName' => $ControllerName,
            'controllerNameLower' => $controllerNameLower,
            'EntityName' => $entityName,
            'entityName' => $entityNameLower,
            'entityNameLower' => $entityNameLower,
            'entityNamePlural' => $entityNamePlural,
            'entityNameSnakeCase' => $entityNameSnakeCase,
            'exportFields' => $exportFields,
            'exportFieldsContent' => $exportFieldsContent,
            'entityImports' => $this->generateEntityImports($controller),
            'entityMethods' => $this->generateEntityMethods($controller),
            'errorMessages' => $this->generateErrorMessages($controller),
            'positionMethods' => $this->generatePositionMethods($controller),
            'imageMethods' => $this->generateImageMethods($controller),
            'bulkDeleteImageLogic' => $this->generateBulkDeleteImageLogic($controller),
            'displayName' => $this->config->getDisplayName(),
            'headerTitle' => $this->getHeaderTitle($controller),
        ];
    }

    protected function getHeaderTitle(array $controller): string
    {
        if (!empty($controller['headerTitle'])) {
            return $controller['headerTitle'];
        }

        if (!empty($controller['linkedToEntity']) && !empty($controller['entityId'])) {
            $entity = $this->config->getEntityById($controller['entityId']);
            if (!empty($entity)) {
                return 'Liste des ' . Str::plural(Str::camel($entity['name']));
            }
        }

        return $this->config->getDisplayName();
    }

    protected function getConditions(array $controller): array
    {
        $isEntity = !empty($controller['linkedToEntity']);
        $isConfigController = !empty($controller['isConfigController']);

        $hasConfigueImage = $isConfigController && 
            isset($controller['configFields']) &&
            $this->hasImage($controller['configFields'])
        ;

        $conditions = [
            'isEntity' => $isEntity,
            'isEntityController' => $isEntity,
            'isNotEntity' => !$isEntity && !$isConfigController,
            'isConfigurationController' => $isConfigController,
            'hasImage' => false,
            'hasConfigueImage' => $hasConfigueImage,
            'hasPosition' => false,
            'hasActive' => false,
            'hasLang' => false,
        ];

        // Si le controller est lié à une entité, vérifier les propriétés spéciales
        if ($isEntity && !empty($controller['entityId'])) {
            $entity = $this->config->getEntityById($controller['entityId']);

            if (!empty($entity)) {
                $conditions['hasImage'] = !empty($entity['hasMainImage']);
                $conditions['hasPosition'] = !empty($entity['hasSortPosition']);
                $conditions['hasActive'] = $this->hasFieldNamed($entity, 'active');
                $conditions['hasLang'] = !empty($entity['isMultilang']);
            }
        }

        return $conditions;
    }

    public function hasImage(array $fields) {
        foreach($fields as $field) {
            if ($field['type'] === 'image') {
                return true;
            }
        }
        return false;
    }

    protected function hasFieldNamed(array $entity, string $fieldName): bool
    {
        if (empty($entity['fields'])) {
            return false;
        }

        foreach ($entity['fields'] as $field) {
            if ($field['name'] === $fieldName) {
                return true;
            }
        }

        return false;
    }

    protected function generateExportFields(array $entity): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $fields = [];

        foreach ($entity['fields'] as $field) {
            $fieldName = $field['name'];
            $fieldLabel = Str::ucfirst($field['name']);

            $fields[] = "'{$fieldName}' => \$this->trans('{$fieldLabel}', [], 'Admin.Global'),";
        }

        return implode("\n            ", $fields);
    }

    protected function generateExportFieldsContent(array $entity): string
    {
        if (empty($entity['fields'])) {
            return '';
        }

        $fields = [];

        foreach ($entity['fields'] as $field) {
            $fieldName = $field['name'];
            $snakeCase = Str::snake($fieldName);

            $fields[] = "'{$fieldName}' => \$record['{$snakeCase}'],";
        }

        return implode("\n                ", $fields);
    }

    protected function generateEntityImports(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity)) {
            return '';
        }

        $AuthorName = Str::ucfirst($this->config->getAuthorName());
        $ModuleName = Str::ucfirst($this->config->getModuleName());
        $EntityName = Str::ucfirst($entity['name']);
        $hasActive = $this->hasFieldNamed($entity, 'active');
        $hasPosition = !empty($entity['hasSortPosition']);

        $imports = [];

        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\BulkDelete{$EntityName}Command;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\BulkDisable{$EntityName}Command;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\BulkEnable{$EntityName}Command;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\Delete{$EntityName}Command;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Exception\\CannotDeleteImage{$EntityName}Exception;";

        if ($hasActive) {
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\Toggle{$EntityName}Command;";
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Exception\\CannotToggle{$EntityName}Exception;";
        }

        if ($hasPosition) {
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Command\\Update{$EntityName}PositionCommand;";
            $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Exception\\CannotUpdate{$EntityName}PositionException;";
        }

        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Exception\\Invalid{$EntityName}IdException;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Exception\\InvalidBulkId{$EntityName}Exception;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Grid\\Definition\\Factory\\{$EntityName}DefinitionFactory;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Grid\\Filters\\{$EntityName}Filters;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Query\\Get{$EntityName}State;";
        $imports[] = "use {$AuthorName}\\Module\\{$ModuleName}\\Uploader\\CustomImageUploader;";

        return implode("\n", $imports);
    }

    protected function generateEntityMethods(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity)) {
            return '';
        }

        $hasActive = $this->hasFieldNamed($entity, 'active');
        $entityName = Str::ucfirst($entity['name']);
        $entityNameLower = Str::camel($entity['name']);
        $entityNamePlural = Str::plural($entityNameLower);
        $moduleNameLower = Str::camel($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $hasImage = !empty($entity['hasMainImage']);

        $methods = [];

        // Delete method
        $methods[] = $this->generateDeleteMethod($entityName, $entityNameLower, $moduleName, $hasImage);

        if ($hasActive) {
            $methods[] = $this->generateBulkMethods($entityName, $entityNameLower, $entityNamePlural, $moduleNameLower, $moduleName);
            $methods[] = $this->generateToggleMethod($entityName, $entityNameLower);
        }

        // Export method
        $methods[] = $this->generateExportMethod($controller);

        return implode("\n\n    ", array_filter($methods));
    }

    protected function generateDeleteMethod(string $entityName, string $entityNameLower, string $moduleName, bool $hasImage): string
    {
        $method = "/**\n";
        $method .= "     * @param \${$entityNameLower}Id\n";
        $method .= "     * @param Request \$request\n";
        $method .= "     * @return RedirectResponse\n";
        if ($hasImage) {
            $method .= "     * @throws CannotDeleteImage{$entityName}Exception|Invalid{$entityName}IdException\n";
        }
        $method .= "     * @throws Invalid{$entityName}IdException\n";
        $method .= "     */\n";
        $method .= "    public function deleteAction(\${$entityNameLower}Id, Request \$request): RedirectResponse\n";
        $method .= "    {\n";
        $method .= "        \$res = \$this->getCommandBus()->handle(new Delete{$entityName}Command((int) \${$entityNameLower}Id));\n\n";
        $method .= "        if (\$res) {\n";
        if ($hasImage) {
            $method .= "            \$this->deleteUploadedImage(\${$entityNameLower}Id);\n";
        }
        $method .= "            \$this->addFlash(\n";
        $method .= "                'success',\n";
        $method .= "                \$this->trans('Successful deletion.', [], 'Admin.Notifications.Success')\n";
        $method .= "            );\n";
        $method .= "        } else {\n";
        $method .= "            \$this->addFlash(\n";
        $method .= "                'error',\n";
        $method .= "                \$this->trans('Something went wrong.', [], 'Admin.Notifications.Error')\n";
        $method .= "            );\n";
        $method .= "        }\n\n";
        $method .= "        return \$this->redirectToRoute('{$moduleName}_{$entityNameLower}_index');\n";
        $method .= "    }";

        return $method;
    }

    protected function generateBulkMethods(string $entityName, string $entityNameLower, string $entityNamePlural, string $moduleNameLower, string $moduleName): string
    {
        $methods = [];

        // Bulk Enable
        $methods[] = "/**\n";
        $methods[] = "     * Changes multiple {$entityNameLower} statuses to enabled.\n";
        $methods[] = "     *\n";
        $methods[] = "     * @param Request \$request\n";
        $methods[] = "     * @return RedirectResponse\n";
        $methods[] = "     */\n";
        $methods[] = "    public function bulkStatusEnableAction(Request \$request): RedirectResponse\n";
        $methods[] = "    {\n";
        $methods[] = "        \${$entityNamePlural}ToEnable = \$request->request->get('{$moduleNameLower}_{$entityNameLower}_{$entityNameLower}_id');\n\n";
        $methods[] = "        try {\n";
        $methods[] = "            \${$entityNamePlural}ToEnable = array_map(function (\$item) {\n";
        $methods[] = "                return (int) \$item;\n";
        $methods[] = "            }, \${$entityNamePlural}ToEnable);\n\n";
        $methods[] = "            \$this->getCommandBus()->handle(\n";
        $methods[] = "                new BulkEnable{$entityName}Command(\${$entityNamePlural}ToEnable)\n";
        $methods[] = "            );\n\n";
        $methods[] = "            \$this->addFlash(\n";
        $methods[] = "                'success',\n";
        $methods[] = "                \$this->trans('The status has been successfully updated.', [], 'Admin.Notifications.Success')\n";
        $methods[] = "            );\n";
        $methods[] = "        } catch (Invalid{$entityName}IdException | InvalidBulkId{$entityName}Exception \$e) {\n";
        $methods[] = "            \$this->addFlash(\n";
        $methods[] = "                'error',\n";
        $methods[] = "                \$this->getErrorMessageForException(\$e, \$this->getErrorMessages())\n";
        $methods[] = "            );\n";
        $methods[] = "        }\n\n";
        $methods[] = "        return \$this->redirectToRoute('{$moduleName}_{$entityNameLower}_index');\n";
        $methods[] = "    }\n\n";

        // Bulk Disable
        $methods[] = "    /**\n";
        $methods[] = "     * Changes multiple {$entityNameLower} statuses to disable.\n";
        $methods[] = "     *\n";
        $methods[] = "     * @param Request \$request\n";
        $methods[] = "     * @return RedirectResponse\n";
        $methods[] = "     */\n";
        $methods[] = "    public function bulkStatusDisableAction(Request \$request): RedirectResponse\n";
        $methods[] = "    {\n";
        $methods[] = "        \${$entityNamePlural}ToDisable = \$request->request->get('{$moduleNameLower}_{$entityNameLower}_{$entityNameLower}_id');\n\n";
        $methods[] = "        try {\n";
        $methods[] = "            \${$entityNamePlural}ToDisable = array_map(function (\$item) {\n";
        $methods[] = "                return (int) \$item;\n";
        $methods[] = "            }, \${$entityNamePlural}ToDisable);\n\n";
        $methods[] = "            \$this->getCommandBus()->handle(\n";
        $methods[] = "                new BulkDisable{$entityName}Command(\${$entityNamePlural}ToDisable)\n";
        $methods[] = "            );\n\n";
        $methods[] = "            \$this->addFlash(\n";
        $methods[] = "                'success',\n";
        $methods[] = "                \$this->trans('The status has been successfully updated.', [], 'Admin.Notifications.Success')\n";
        $methods[] = "            );\n";
        $methods[] = "        } catch (Invalid{$entityName}IdException | InvalidBulkId{$entityName}Exception \$e) {\n";
        $methods[] = "            \$this->addFlash(\n";
        $methods[] = "                'error',\n";
        $methods[] = "                \$this->getErrorMessageForException(\$e, \$this->getErrorMessages())\n";
        $methods[] = "            );\n";
        $methods[] = "        }\n\n";
        $methods[] = "        return \$this->redirectToRoute('{$moduleName}_{$entityNameLower}_index');\n";
        $methods[] = "    }";

        return implode("", $methods);
    }

    protected function generateToggleMethod(string $entityName, string $entityNameLower): string
    {
        $method = "/**\n";
        $method .= "     * Toggle category status.\n";
        $method .= "     *\n";
        $method .= "     * @AdminSecurity(\n";
        $method .= "     *     \"is_granted(['update'], request.get('_legacy_controller'))\",\n";
        $method .= "     *     message=\"You do not have permission to update this.\"\n";
        $method .= "     * )\n";
        $method .= "     *\n";
        $method .= "     * @param int \${$entityNameLower}Id\n";
        $method .= "     *\n";
        $method .= "     * @return JsonResponse\n";
        $method .= "     */\n";
        $method .= "    public function toggleAction(int \${$entityNameLower}Id): JsonResponse\n";
        $method .= "    {\n";
        $method .= "        try {\n";
        $method .= "            \$isEnabled = \$this->getQueryBus()->handle(new Get{$entityName}State((int) \${$entityNameLower}Id));\n\n";
        $method .= "            \$this->getCommandBus()->handle(\n";
        $method .= "                new Toggle{$entityName}Command((int) \${$entityNameLower}Id, !\$isEnabled)\n";
        $method .= "            );\n\n";
        $method .= "            \$response = [\n";
        $method .= "                'status' => true,\n";
        $method .= "                'message' => \$this->trans('The status has been successfully updated.', [], 'Admin.Notifications.Success'),\n";
        $method .= "            ];\n";
        $method .= "        } catch (CannotToggle{$entityName}Exception | Invalid{$entityName}IdException \$e) {\n";
        $method .= "            \$response = [\n";
        $method .= "                'status' => false,\n";
        $method .= "                'message' => \$this->getErrorMessageForException(\$e, \$this->getErrorMessages()),\n";
        $method .= "            ];\n";
        $method .= "        }\n\n";
        $method .= "        return \$this->json(\$response);\n";
        $method .= "    }";

        return $method;
    }

    protected function generateExportMethod(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity)) {
            return '';
        }

        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $entityNameSnakeCase = Str::snake($entity['name']);
        $moduleNameLower = Str::camel($this->config->getModuleName());
        $moduleName = Str::lower($this->config->getModuleName());
        $hasLang = !empty($entity['isMultilang']);

        $method = "public function exportAction(\n";
        $method .= "        {$EntityName}Filters \$filters,\n";
        $method .= "        #[Autowire(service: '{$moduleNameLower}.{$entityName}.grid.grid_factory')]\n";
        $method .= "        \${$entityName}GridFactory\n";
        $method .= "    ): CsvResponse {\n";
        $method .= "        \$filters = new {$EntityName}Filters(['limit' => null] + \$filters->all());\n";
        $method .= "        \${$entityName}Grid = \${$entityName}GridFactory->getGrid(\$filters);\n\n";
        $method .= "        \$headers = [\n";
        $method .= "            '{$EntityName}Id' => \$this->trans('ID', [], 'Admin.Global'),\n";
        if ($hasLang) {
            $method .= "            'langId' => \$this->trans('Langue', [], 'Admin.Global'),\n";
        }
        $method .= "            " . $this->generateExportFields($entity) . "\n";
        $method .= "        ];\n\n";
        $method .= "        \$data = [];\n\n";
        $method .= "        foreach (\${$entityName}Grid->getData()->getRecords()->all() as \$record) {\n";
        $method .= "            \$data[] = [\n";
        $method .= "                '{$EntityName}Id' => \$record['{$moduleName}_{$entityNameSnakeCase}_id'],\n";
        if ($hasLang) {
            $method .= "                'langId' => \$record['id_lang'],\n";
        }
        $method .= "                " . $this->generateExportFieldsContent($entity) . "\n";
        $method .= "            ];\n";
        $method .= "        }\n\n";
        $method .= "        return (new CsvResponse())\n";
        $method .= "            ->setData(\$data)\n";
        $method .= "            ->setHeadersData(\$headers)\n";
        $method .= "            ->setFileName('{$entityNameSnakeCase}_' . date('Y-m-d_His') . '.csv');\n";
        $method .= "    }";

        return $method;
    }

    protected function generateErrorMessages(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity)) {
            return '';
        }

        $EntityName = Str::ucfirst($entity['name']);
        $hasImage = !empty($entity['hasMainImage']);
        $hasActive = $this->hasFieldNamed($entity, 'active');
        $hasPosition = !empty($entity['hasSortPosition']);

        $messages = [];

        if ($hasImage) {
            $messages[] = "CannotDeleteImage{$EntityName}Exception::class => \$this->trans('Unable to delete image.', [], 'Admin.Notifications.Error'),";
        }

        if ($hasActive) {
            $messages[] = "CannotToggle{$EntityName}Exception::class => \$this->trans('Unable to toggle {$EntityName} status.', [], 'Admin.Notifications.Error'),";
        }

        if ($hasPosition) {
            $messages[] = "CannotUpdate{$EntityName}PositionException::class => \$this->trans('Unable to update {$EntityName} position.', [], 'Admin.Notifications.Error'),";
        }

        return implode("\n            ", $messages);
    }

    private function hasPositionProperty(array $entity): bool
    {
        foreach ($entity['fields'] as $field) {
            if ($field['name'] === 'position') {
                return true;
            }
        }
        return isset($entity['hasSortPosition']) && $entity['hasSortPosition'];
    }

    protected function generatePositionMethods(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity) || !$this->hasPositionProperty($entity)) {
            return '';
        }

        $EntityName = Str::ucfirst($entity['name']);
        $entityNameLower = Str::camel($entity['name']);
        $moduleName = Str::lower($this->config->getModuleName());

        $method = "/**\n";
        $method .= "     * @AdminSecurity(\"is_granted('update', request.get('_legacy_controller'))\", message=\"Access denied.\")\n";
        $method .= "     *\n";
        $method .= "     * @param Request \$request\n";
        $method .= "     *\n";
        $method .= "     * @throws \\Exception\n";
        $method .= "     *\n";
        $method .= "     * @return RedirectResponse\n";
        $method .= "     */\n";
        $method .= "    public function updatePositionsAction(Request \$request)\n";
        $method .= "    {\n";
        $method .= "        \$positionsData = [\n";
        $method .= "            'positions' => \$request->request->get('positions', null),\n";
        $method .= "        ];\n\n";
        $method .= "        try {\n";
        $method .= "            \$this->getCommandBus()->handle(\n";
        $method .= "                new Update{$EntityName}PositionCommand(\$positionsData)\n";
        $method .= "            );\n\n";
        $method .= "            \$this->addFlash('success', \$this->trans('Successful update.', [], 'Admin.Notifications.Success'));\n";
        $method .= "        } catch (CannotUpdate{$EntityName}PositionException \$e) {\n";
        $method .= "            \$this->addFlash(\n";
        $method .= "                'error',\n";
        $method .= "                \$this->getErrorMessageForException(\$e, \$this->getErrorMessages())\n";
        $method .= "            );\n";
        $method .= "        }\n\n";
        $method .= "        return \$this->redirectToRoute('{$moduleName}_{$entityNameLower}_index');\n";
        $method .= "    }";

        return $method;
    }

    protected function generateImageMethods(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity) || empty($entity['hasMainImage'])) {
            return '';
        }

        $EntityName = Str::ucfirst($entity['name']);
        $entityName = Str::camel($entity['name']);
        $entityNameLower = Str::camel($entity['name']);
        $moduleName = Str::lower($this->config->getModuleName());

        $methods = [];

        // Delete image method
        $methods[] = "/**\n";
        $methods[] = "     * @param int \${$entityNameLower}Id\n";
        $methods[] = "     * @return RedirectResponse\n";
        $methods[] = "     */\n";
        $methods[] = "    public function deleteImageAction(int \${$entityNameLower}Id): RedirectResponse\n";
        $methods[] = "    {\n";
        $methods[] = "        try {\n";
        $methods[] = "            \$this->deleteUploadedImage(\${$entityNameLower}Id);\n\n";
        $methods[] = "            \$this->addFlash(\n";
        $methods[] = "                'success',\n";
        $methods[] = "                \$this->trans('The image was successfully deleted.', [], 'Admin.Notifications.Success')\n";
        $methods[] = "            );\n";
        $methods[] = "        } catch (CannotDeleteImage{$EntityName}Exception \$e) {\n";
        $methods[] = "            \$this->addFlash('error', \$this->getErrorMessageForException(\$e, \$this->getErrorMessages()));\n";
        $methods[] = "        }\n\n";
        $methods[] = "        return \$this->redirectToRoute('{$moduleName}_{$entityNameLower}_edit', [\n";
        $methods[] = "            '{$entityName}Id' => \${$entityNameLower}Id\n";
        $methods[] = "        ]);\n";
        $methods[] = "    }\n\n";

        // Delete uploaded image private method
        $methods[] = "    /**\n";
        $methods[] = "     * @param int \${$entityNameLower}Id\n";
        $methods[] = "     *\n";
        $methods[] = "     * @return void\n";
        $methods[] = "     * @throws CannotDeleteImage{$EntityName}Exception\n";
        $methods[] = "     */\n";
        $methods[] = "    private function deleteUploadedImage(int \${$entityNameLower}Id): void\n";
        $methods[] = "    {\n";
        $methods[] = "        \$imgPath = _PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH .\"{$EntityName}/\". \${$entityNameLower}Id . '.jpg';\n\n";
        $methods[] = "        if (!file_exists(\$imgPath)) {\n";
        $methods[] = "            return;\n";
        $methods[] = "        }\n\n";
        $methods[] = "        if (unlink(\$imgPath)) {\n";
        $methods[] = "            return;\n";
        $methods[] = "        }\n\n";
        $methods[] = "        throw new CannotDeleteImage{$EntityName}Exception(sprintf(\n";
        $methods[] = "            'Cannot delete image with id \"%s\"',\n";
        $methods[] = "            \${$entityNameLower}Id . '.jpg'\n";
        $methods[] = "        ));\n";
        $methods[] = "    }";

        return implode("", $methods);
    }

    protected function generateBulkDeleteImageLogic(array $controller): string
    {
        if (empty($controller['linkedToEntity']) || empty($controller['entityId'])) {
            return '';
        }

        $entity = $this->config->getEntityById($controller['entityId']);
        if (empty($entity) || empty($entity['hasMainImage'])) {
            return '';
        }

        $entityNamePlural = Str::plural(Str::camel($entity['name']));

        return "foreach (\${$entityNamePlural}ToDelete as \$id) {\n" .
            "                    \$this->deleteUploadedImage(\$id);\n" .
            "                }";
    }
}
