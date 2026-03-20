import { type ModuleFormValues } from "@/components/generator/schema"

export function buildVariables(
    formValues: ModuleFormValues,
): Record<string, string> {
    const moduleName = formValues.moduleName || "mymodule"
    const authorName = formValues.authorName || "Author"
    return {
        moduleName: moduleName.toLowerCase(),
        ModuleName:
            moduleName.charAt(0).toUpperCase() + moduleName.slice(1),
        authorName: authorName.toLowerCase(),
        AuthorName:
            authorName.charAt(0).toUpperCase() + authorName.slice(1),
        displayName: formValues.displayName || moduleName,
        description:
            formValues.description || `Description du module ${moduleName}`,
    }
}

/**
 * Build the main module PHP file preview with conditional sections
 * matching the real stubs (8/modulename.stub and 9/modulename.stub).
 */
function buildMainModulePreview(
    variables: Record<string, string>,
    formValues?: ModuleFormValues,
): string {
    const v = variables
    const version = formValues?.prestashopVersion ?? "9"
    const hasHooks = formValues?.hooks?.some((h) => h.name) ?? false
    const hasFeatures = formValues?.features?.some((f) => f.name) ?? false
    const hasAnyHook = hasHooks || hasFeatures

    const hasControllerWithEntity = formValues?.adminControllers?.some(
        (c) => c.name && c.linkedToEntity && c.entityId,
    ) ?? false
    const hasControllerConfig = formValues?.adminControllers?.some(
        (c) => c.name && c.isConfigController,
    ) ?? false
    const hasWelcomePage = formValues?.hasWelcomePage ?? true
    const hasNotController = !hasControllerWithEntity && !hasControllerConfig && hasWelcomePage
    const hasGetContent = hasControllerConfig || hasControllerWithEntity || hasWelcomePage

    // Namespace differs between PS8 and PS9
    const nsPrefix = version === "9"
        ? `${v.AuthorName}\\Module\\${v.ModuleName}`
        : `${v.AuthorName}\\${v.ModuleName}`

    const psMinVersion = version === "9" ? "9.0.0" : "8.0.0"

    // Build use statements
    const useStatements: string[] = []
    if (hasAnyHook) {
        useStatements.push(`use ${nsPrefix}\\HookDispatcher;`)
    }
    useStatements.push(`use ${nsPrefix}\\Install\\Installer;`)
    if (hasGetContent && (hasControllerConfig || hasControllerWithEntity)) {
        useStatements.push(`use PrestaShop\\PrestaShop\\Adapter\\SymfonyContainer;`)
    }

    // Build getContent() body
    let getContentBody = ""
    if (hasControllerWithEntity) {
        const ctrl = formValues!.adminControllers.find(
            (c) => c.name && c.linkedToEntity && c.entityId,
        )
        const entity = formValues!.entities.find((e) => e.id === ctrl?.entityId)
        const entitySnake = entity?.name
            ? entity.name.charAt(0).toLowerCase() + entity.name.slice(1)
            : "entity"
        getContentBody = `        Tools::redirectAdmin(
            SymfonyContainer::getInstance()
                ->get('router')
                ->generate('${v.moduleName}_${entitySnake}_index')
        );`
    } else if (hasControllerConfig) {
        const ctrl = formValues!.adminControllers.find(
            (c) => c.name && c.isConfigController,
        )
        const ctrlNameLower = ctrl?.name?.toLowerCase() ?? "config"
        getContentBody = `        Tools::redirectAdmin(
            SymfonyContainer::getInstance()
                ->get('router')
                ->generate('${v.moduleName}_${ctrlNameLower}_configuration_form')
        );`
    } else {
        getContentBody = `        return $this->display(__FILE__, 'views/templates/admin/configure.tpl');`
    }

    // Build hooks section
    const hooksSection = hasAnyHook
        ? `
    public function __call(string $hookName, array $arguments)
    {
        return $this->getHookDispatcher()
            ->dispatch($hookName, $arguments[0] ?? []);
    }

    protected function getHookDispatcher(): HookDispatcher
    {
        if (!$this->hookDispatcher) {
            $this->hookDispatcher = new HookDispatcher($this);
        }
        return $this->hookDispatcher;
    }
`
        : ""

    const hookDispatcherProp = hasAnyHook
        ? `
    /**
     * @var HookDispatcher
     */
    protected $hookDispatcher;
`
        : ""

    // Build getContent section
    const getContentSection = hasGetContent
        ? `

    public function getContent()
    {
${getContentBody}
    }
`
        : ""

    return `<?php
declare(strict_types=1);

${useStatements.join("\n")}

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

class ${v.ModuleName} extends Module
{${hookDispatcherProp}
    public function __construct()
    {
        $this->name = '${v.moduleName}';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = '${v.authorName}';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans('${v.displayName}', [], 'Modules.${v.ModuleName}.Admin');
        $this->description = $this->trans('${v.description}', [], 'Modules.${v.ModuleName}.Admin');
        $this->ps_versions_compliancy = array('min' => '${psMinVersion}', 'max' => _PS_VERSION_);
    }

    public function install()
    {
        if (!parent::install()) {
            return false;
        }
        return (new Installer($this))->install();
    }

    public function uninstall()
    {
        return (new Installer($this))->unInstall()
            && parent::uninstall();
    }
${getContentSection}
    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }
${hooksSection}
    public function cacheId($name = null)
    {
        return $this->getCacheId($name);
    }
}`
}

// ---------------------------------------------------------------------------
// Stub templates (simplified, representative previews)
// ---------------------------------------------------------------------------

// mainModuleTemplate is now generated dynamically by buildMainModulePreview()

const composerTemplate = `{
    "name": "{authorName}/{moduleName}",
    "description": "{description}",
    "autoload": {
        "psr-4": {
            "{AuthorName}\\\\{ModuleName}\\\\": "src/"
        }
    },
    "require": {
        "php": ">=7.2"
    }
}`

const entityTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Entity;

use Doctrine\\ORM\\Mapping as ORM;

#[ORM\\Entity]
#[ORM\\Table(name: '{moduleName}_{entityName}')]
class {EntityName}
{
    #[ORM\\Id]
    #[ORM\\GeneratedValue]
    #[ORM\\Column(type: 'integer')]
    private int $id;

    // Fields will be generated based on your configuration
}`

const commandTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Command;

class Add{EntityName}Command
{
    // Command properties from entity fields
    // Immutable: set via constructor, read via getters
}`

const repositoryTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Repository;

use Doctrine\\ORM\\EntityRepository;

class {EntityName}Repository extends EntityRepository
{
    // CRUD methods for {EntityName}
}`

const apiResourceTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\Module\\{ModuleName}\\ApiPlatform\\Resources;

use ApiPlatform\\Metadata\\ApiResource;
use PrestaShopBundle\\ApiPlatform\\Metadata\\CQRSGet;
use PrestaShopBundle\\ApiPlatform\\Metadata\\CQRSCreate;

#[ApiResource(
    operations: [
        new CQRSGet(uriTemplate: '/{moduleName}/{entityName}/{id}'),
        new CQRSCreate(uriTemplate: '/{moduleName}/{entityName}'),
    ],
)]
class {EntityName}
{
}`

function buildInstallerPreview(
    variables: Record<string, string>,
    formValues?: ModuleFormValues,
): string {
    const v = variables
    const hasAdminControllers = formValues?.adminControllers?.some((c) => c.name) ?? false
    const hasDatabase = (formValues?.entities?.some((e) => e.name) ?? false) || (formValues?.tables?.some((t) => t.name) ?? false)
    const hasProductFeatures = formValues?.features?.some((f) => f.name && f.pageType === "product") ?? false
    const hooks = formValues?.hooks?.filter((h) => h.name) ?? []
    const displayName = formValues?.displayName || v.ModuleName

    // Build tabs array
    let tabsSection = ""
    if (hasAdminControllers) {
        const controllers = formValues!.adminControllers.filter((c) => c.name)
        let tabEntries = `        [\n            'class_name' => 'Admin${v.ModuleName}Controller',\n            'parent_class_name' => 'CONFIGURE',\n            'name' => '${displayName}',\n            'wording' => '${displayName}',\n            'wording_domain' => 'Modules.${v.ModuleName}.Admin',\n        ],\n`
        for (const ctrl of controllers) {
            const name = ctrl.sidebarTitle || ctrl.name.replace(/^Admin/, "").replace(/Controller$/, "")
            tabEntries += `        [\n            'class_name' => '${ctrl.name}',\n            'parent_class_name' => 'Admin${v.ModuleName}Controller',\n            'name' => '${name}',\n            'wording' => '${name}',\n            'wording_domain' => 'Modules.${v.ModuleName}.Admin',\n        ],\n`
        }
        tabsSection = `\n    /**\n     * @var array[]\n     */\n    private $tabs = [\n${tabEntries}    ];\n`
    }

    // Build hooks list
    let hookNames = ""
    if (hasProductFeatures) {
        hookNames += `            'actionGetProductPropertiesAfter',\n            'actionProductFormBuilderModifier',\n            'actionAfterUpdateProductFormHandler',\n            'actionProductGridDefinitionModifier',\n            'filterProductContent',\n`
    }
    for (const hook of hooks) {
        hookNames += `            '${hook.name}',\n`
    }

    // Build install() body
    let installBody = `        if (!$this->registerHooks()) {\n            return false;\n        }\n`
    if (hasAdminControllers) {
        installBody += `        if (!$this->installTab()) {\n            return false;\n        }\n`
    }
    if (hasDatabase) {
        installBody += `        if (!$this->installDatabase()) {\n            return false;\n        }\n`
    }
    installBody += `        return true;`

    // Build uninstall() body
    let uninstallBody = ""
    if (hasAdminControllers) {
        uninstallBody += `        if (!$this->unInstallTab()) {\n            return false;\n        }\n`
    }
    if (hasDatabase) {
        uninstallBody += `        if (!$this->unInstallDatabase()) {\n            return false;\n        }\n`
    }
    uninstallBody += `        return true;`

    // Build use statements
    let useStatements = "use Language;\nuse Module;\nuse Tab;\nuse Db;"

    // Build tab methods
    let tabMethods = ""
    if (hasAdminControllers) {
        tabMethods = `

    protected function installTab(): bool
    {
        $languages = Language::getLanguages();

        foreach ($this->tabs as $t) {
            $exist = Tab::getIdFromClassName($t['class_name']);
            if(!$exist) {
                $tab = new Tab();
                $tab->active = true;
                $tab->enabled = true;
                $tab->module = $this->module->name;
                $tab->class_name = $t['class_name'];
                $tab->id_parent = (int)Tab::getInstanceFromClassName($t['parent_class_name'])->id;

                foreach ($languages as $language) {
                    $tab->name[$language['id_lang']] = $t['name'];
                }

                $tab->wording = $t['wording'] ?? "";
                $tab->wording_domain = $t['wording_domain'] ?? "";
                $tab->save();
            }
        }
        return true;
    }

    protected function unInstallTab(): bool
    {
        foreach ($this->tabs as $t) {
            $id = Tab::getIdFromClassName($t['class_name']);
            if ($id) {
                $tab = new Tab($id);
                $tab->delete();
            }
        }
        return true;
    }`
    }

    // Build database methods
    let dbMethods = ""
    if (hasDatabase) {
        dbMethods = `

    public function installDatabase(): bool
    {
        return $this->executeQueries(Database::installQueries());
    }

    public function unInstallDatabase(): bool
    {
        return $this->executeQueries(Database::uninstallQueries());
    }

    protected function executeQueries(array $queries): bool
    {
        if (empty($queries)) return true;
        foreach ($queries as $query) {
            if(!Db::getInstance()->execute($query)) {
                return false;
            }
        }
        return true;
    }`
    }

    return `<?php
declare(strict_types=1);

namespace ${v.AuthorName}\\${v.ModuleName}\\Install;

${useStatements}

class Installer
{
${tabsSection}
    private Module $module;

    public function __construct(Module $module)
    {
        $this->module = $module;
    }

    public function install(): bool
    {
${installBody}
    }

    public function unInstall(): bool
    {
${uninstallBody}
    }

    public function registerHooks(): bool
    {
        return $this->module->registerHook([
${hookNames}        ]);
    }${tabMethods}${dbMethods}
}`
}

const databaseTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Install;

use Db;

class Database
{
    public function install(): bool
    {
        return $this->executeSql($this->getInstallSql());
    }

    public function uninstall(): bool
    {
        return $this->executeSql($this->getUninstallSql());
    }

    private function executeSql(array $queries): bool
    {
        foreach ($queries as $query) {
            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }
        return true;
    }

    private function getInstallSql(): array
    {
        return [
            // CREATE TABLE statements will be generated here
        ];
    }

    private function getUninstallSql(): array
    {
        return [
            // DROP TABLE statements will be generated here
        ];
    }
}`

const commandHandlerTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\CommandHandler;

use {AuthorName}\\{ModuleName}\\Command\\{prefix}{EntityName}Command;
use {AuthorName}\\{ModuleName}\\Repository\\{EntityName}Repository;

class {prefix}{EntityName}CommandHandler implements {prefix}{EntityName}CommandHandlerInterface
{
    private {EntityName}Repository $repository;

    public function __construct({EntityName}Repository $repository)
    {
        $this->repository = $repository;
    }

    public function handle({prefix}{EntityName}Command $command): void
    {
        // Handle the command
    }
}`

const hookTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Hook;

class {hookName} extends AbstractHook
{
    public function execute(array $params): string
    {
        // Hook logic here
        return '';
    }
}`

const hookDispatcherTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName};

class HookDispatcher
{
    private array $hooks = [];

    public function dispatch(string $hookName, array $params): string
    {
        if (isset($this->hooks[$hookName])) {
            return $this->hooks[$hookName]->execute($params);
        }
        return '';
    }
}`

const configCommonTemplate = `services:
  _defaults:
    public: true`

const configRoutesTemplate = `# Routes for {moduleName}
# Entity-specific routes are imported from config/routes/`

const configAdminServicesTemplate = `imports:
  - { resource: ../common.yml }

services:
  _defaults:
    public: true

  # Admin services for {moduleName}
  # Entity services, form types, grid definitions will be added here`

const configAdminServicesV9Template = `imports:
  - { resource: ../common.yml }

services:
  _defaults:
    autowire: true
    autoconfigure: true
    public: true

  {AuthorName}\\Module\\{ModuleName}\\:
    resource: '../../src/'
    exclude: '../../src/{Entity,Install}'

  # Admin services for {moduleName}`

const configFrontServicesTemplate = `imports:
  - { resource: ../common.yml }

services:
  _defaults:
    public: true

  # Front services for {moduleName}`

const configEntityRoutesTemplate = `{moduleName}_{entityName}_index:
    path: /{moduleName}/{entityName}/
    methods: [GET]
    defaults:
        _controller: '{AuthorName}\\{ModuleName}\\Controller\\{controllerName}::indexAction'

{moduleName}_{entityName}_create:
    path: /{moduleName}/{entityName}/create
    methods: [GET, POST]
    defaults:
        _controller: '{AuthorName}\\{ModuleName}\\Controller\\{controllerName}::createAction'

{moduleName}_{entityName}_edit:
    path: /{moduleName}/{entityName}/{id}/edit
    methods: [GET, POST]
    requirements:
        id: '\\d+'
    defaults:
        _controller: '{AuthorName}\\{ModuleName}\\Controller\\{controllerName}::editAction'`

function buildControllerPreview(
    variables: Record<string, string>,
    controllerName: string,
    formValues?: ModuleFormValues,
): string {
    const v = variables
    const ctrl = formValues?.adminControllers?.find((c) => c.name === controllerName)
    const isConfig = ctrl?.isConfigController ?? false
    const isEntity = ctrl?.linkedToEntity ?? false
    const displayName = formValues?.displayName || v.ModuleName

    if (isConfig) {
        const ctrlNameLower = controllerName.toLowerCase()
        const headerTitle = ctrl?.headerTitle || displayName
        return `<?php
declare(strict_types=1);

namespace ${v.AuthorName}\\${v.ModuleName}\\Controller;

use PrestaShopBundle\\Controller\\Admin\\FrameworkBundleAdminController;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class ${controllerName} extends FrameworkBundleAdminController
{
    public function configurationFormAction(Request $request): Response
    {
        $configForm = $this->get('${v.moduleName}.form.data_handler')->getForm();
        $configForm->handleRequest($request);

        if ($configForm->isSubmitted() && $configForm->isValid()) {
            $errors = $this->get('${v.moduleName}.form.data_handler')->save($configForm->getData());
            if (empty($errors)) {
                $this->addFlash('success', $this->trans('Successful update.', 'Admin.Notifications.Success'));
                return $this->redirectToRoute('${v.moduleName}_${ctrlNameLower}_configuration_form');
            }
            $this->flashErrors($errors);
        }

        return $this->render('@Modules/${v.moduleName}/views/templates/admin/${ctrlNameLower}.html.twig', [
            'enableSidebar' => true,
            'layoutTitle' => $this->trans('${headerTitle}', 'Modules.${v.ModuleName}.Admin'),
            'configForm' => $configForm->createView(),
        ]);
    }
}`
    }

    if (isEntity && ctrl?.entityId) {
        const entity = formValues?.entities?.find((e) => e.id === ctrl.entityId)
        const entityName = entity?.name || "Entity"
        const entityNameLower = entityName.charAt(0).toLowerCase() + entityName.slice(1)
        const entityHeaderTitle = ctrl?.headerTitle || `Liste des ${entityName}`
        return `<?php
declare(strict_types=1);

namespace ${v.AuthorName}\\${v.ModuleName}\\Controller;

use PrestaShopBundle\\Controller\\Admin\\FrameworkBundleAdminController;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;

class ${controllerName} extends FrameworkBundleAdminController
{
    public function indexAction(Request $request): Response
    {
        // Grid listing for ${entityName}
        return $this->render('@Modules/${v.moduleName}/views/templates/admin/${entityNameLower}_grid.html.twig', [
            'enableSidebar' => true,
            'layoutTitle' => $this->trans('${entityHeaderTitle}', 'Modules.${v.ModuleName}.Admin'),
        ]);
    }

    public function createAction(Request $request): Response
    {
        // Create form for ${entityName}
    }

    public function editAction(int $${entityNameLower}Id, Request $request): Response
    {
        // Edit form for ${entityName}
    }

    public function deleteAction(int $${entityNameLower}Id, Request $request): RedirectResponse
    {
        // Delete ${entityName}
    }
}`
    }

    return `<?php
declare(strict_types=1);

namespace ${v.AuthorName}\\${v.ModuleName}\\Controller;

use PrestaShopBundle\\Controller\\Admin\\FrameworkBundleAdminController;

class ${controllerName} extends FrameworkBundleAdminController
{
    // Controller actions
}`
}

const gridDefinitionTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Grid\\Definition;

use PrestaShop\\PrestaShop\\Core\\Grid\\Definition\\GridDefinitionInterface;

class DefinitionFactory implements GridDefinitionInterface
{
    // Grid column definitions, filters, bulk actions
}`

const queryStateTemplate = `<?php
declare(strict_types=1);

namespace {AuthorName}\\{ModuleName}\\Query;

class Get{EntityName}State
{
    private int \${entityName}Id;

    public function __construct(int \${entityName}Id)
    {
        \$this->{entityName}Id = \${entityName}Id;
    }

    public function get{EntityName}Id(): int
    {
        return \$this->{entityName}Id;
    }
}`

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

function extractEntityName(filePath: string): {
    entityName: string
    EntityName: string
} {
    const match = filePath.match(/\/([A-Z][a-zA-Z0-9]*)(?:Repository|Command)?\.php$/)
    if (match) {
        const raw = match[1].replace(/^Add/, "")
        return {
            entityName: raw.charAt(0).toLowerCase() + raw.slice(1),
            EntityName: raw,
        }
    }
    return { entityName: "item", EntityName: "Item" }
}

function applyVariables(
    template: string,
    variables: Record<string, string>,
): string {
    let result = template
    for (const [key, value] of Object.entries(variables)) {
        result = result.replaceAll(`{${key}}`, value)
    }
    return result
}

// ---------------------------------------------------------------------------
// Public API
// ---------------------------------------------------------------------------

export function getStubPreview(
    filePath: string,
    variables: Record<string, string>,
    entityName?: string,
    formValues?: ModuleFormValues,
): string | null {
    const normPath = filePath.replace(/\\/g, "/")

    // Entity variables (merge into the main set for replacement)
    const entityVars = { ...variables }
    if (entityName) {
        entityVars.entityName =
            entityName.charAt(0).toLowerCase() + entityName.slice(1)
        entityVars.EntityName =
            entityName.charAt(0).toUpperCase() + entityName.slice(1)
    } else {
        const extracted = extractEntityName(normPath)
        entityVars.entityName = extracted.entityName
        entityVars.EntityName = extracted.EntityName
    }

    // --- Config YAML files ---
    if (normPath === "config/common.yml" || normPath.endsWith("/common.yml")) {
        return applyVariables(configCommonTemplate, entityVars)
    }
    if (normPath === "config/routes.yml" || normPath.endsWith("/config/routes.yml")) {
        return applyVariables(configRoutesTemplate, entityVars)
    }
    if (normPath === "config/admin/services.yml" || normPath.endsWith("/admin/services.yml")) {
        const version = formValues?.prestashopVersion ?? "9"
        if (version === "9") {
            return applyVariables(configAdminServicesV9Template, entityVars)
        }
        return applyVariables(configAdminServicesTemplate, entityVars)
    }
    if (normPath === "config/front/services.yml" || normPath.endsWith("/front/services.yml")) {
        return applyVariables(configFrontServicesTemplate, entityVars)
    }
    if (/config\/routes\/[a-z].*\.yml$/.test(normPath)) {
        // Extract controller name from route file context
        entityVars.controllerName = entityVars.EntityName || "Controller"
        return applyVariables(configEntityRoutesTemplate, entityVars)
    }

    // --- composer.json ---
    if (normPath === "composer.json" || normPath.endsWith("/composer.json")) {
        return applyVariables(composerTemplate, entityVars)
    }

    // --- README.md ---
    if (normPath === "README.md" || normPath.endsWith("/README.md")) {
        return `# ${entityVars.ModuleName}\n\n${entityVars.description}\n\n## Installation\n\n1. Upload the module to your PrestaShop modules directory\n2. Install via the Module Manager\n\n## Author\n\n${entityVars.AuthorName}`
    }

    // --- Asset files ---
    if (normPath.endsWith("/app.css") || normPath === "views/assets/css/app.css") {
        return `/**\n * ${entityVars.ModuleName} — Main Stylesheet\n *\n * @author ${entityVars.AuthorName}\n */\n\n.${entityVars.moduleName}-container {\n    /* Module styles */\n}\n\n.${entityVars.moduleName}-header {\n    /* Header styles */\n}\n\n.${entityVars.moduleName}-content {\n    /* Content styles */\n}`
    }

    if (normPath.endsWith("/app.js") || normPath === "views/assets/js/app.js") {
        return `/**\n * ${entityVars.ModuleName} — Main JavaScript\n *\n * @author ${entityVars.AuthorName}\n */\n\ndocument.addEventListener('DOMContentLoaded', function () {\n    // Module initialization\n    console.log('${entityVars.ModuleName} module loaded');\n});`
    }

    // --- Twig templates ---
    if (normPath.endsWith(".twig")) {
        const templateName = normPath.match(/\/([^/]+)\.twig$/)?.[1] || "template"
        if (normPath.includes("configure")) {
            return `{# ${entityVars.ModuleName} — Configuration template #}\n\n{% extends '@PrestaShop/Admin/layout.html.twig' %}\n\n{% block content %}\n    <div class="${entityVars.moduleName}-configuration">\n        {{ form_start(configurationForm) }}\n            {{ form_widget(configurationForm) }}\n            <button type="submit" class="btn btn-primary">{{ 'Save'|trans }}</button>\n        {{ form_end(configurationForm) }}\n    </div>\n{% endblock %}`
        }
        if (normPath.includes("grid")) {
            return `{# ${entityVars.ModuleName} — Grid template #}\n\n{% extends '@PrestaShop/Admin/layout.html.twig' %}\n\n{% block content %}\n    {% include '@PrestaShop/Admin/Common/Grid/grid_panel.html.twig' with { grid: grid } %}\n{% endblock %}`
        }
        if (normPath.includes("hook")) {
            return `{# ${entityVars.ModuleName} — Hook: ${templateName} #}\n\n<div class="${entityVars.moduleName}-hook ${entityVars.moduleName}-${templateName}">\n    {# Hook content here #}\n</div>`
        }
        if (normPath.includes("front")) {
            return `{# ${entityVars.ModuleName} — Front: ${templateName} #}\n\n<div class="${entityVars.moduleName}-front">\n    <h2>{l s='${entityVars.ModuleName}' mod='${entityVars.moduleName}'}</h2>\n    {# Front content here #}\n</div>`
        }
        return `{# ${entityVars.ModuleName} — ${templateName} #}\n\n{% extends '@PrestaShop/Admin/layout.html.twig' %}\n\n{% block content %}\n    {# Template content here #}\n{% endblock %}`
    }

    // --- PHP files (order matters: specific patterns before generic) ---

    // Installer
    if (/src\/Install\/Installer\.php$/.test(normPath)) {
        return buildInstallerPreview(entityVars, formValues)
    }

    // Database
    if (/src\/Install\/Database\.php$/.test(normPath)) {
        return applyVariables(databaseTemplate, entityVars)
    }

    // Entity file
    if (/src\/Entity\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        return applyVariables(entityTemplate, entityVars)
    }

    // Command Handler
    if (/src\/CommandHandler\/[A-Z][a-zA-Z0-9]*CommandHandler\.php$/.test(normPath)) {
        const handlerMatch = normPath.match(/\/(\w+?)([A-Z][a-zA-Z0-9]*)CommandHandler\.php$/)
        if (handlerMatch) {
            entityVars.prefix = handlerMatch[1]
        }
        return applyVariables(commandHandlerTemplate, entityVars)
    }

    // Command file (Add, Edit, Delete, etc.)
    if (/src\/Command\/[A-Z][a-zA-Z0-9]*Command\.php$/.test(normPath)) {
        return applyVariables(commandTemplate, entityVars)
    }

    // Query state
    if (/src\/Query\/Get[A-Z][a-zA-Z0-9]*State\.php$/.test(normPath)) {
        return applyVariables(queryStateTemplate, entityVars)
    }

    // Query handler
    if (/src\/QueryHandler\//.test(normPath)) {
        return applyVariables(commandHandlerTemplate, entityVars)
    }

    // Repository
    if (/src\/Repository\/[A-Z][a-zA-Z0-9]*Repository\.php$/.test(normPath)) {
        return applyVariables(repositoryTemplate, entityVars)
    }

    // API Resource
    if (/src\/ApiPlatform\/Resources\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        return applyVariables(apiResourceTemplate, entityVars)
    }

    // HookDispatcher
    if (/src\/HookDispatcher\.php$/.test(normPath)) {
        return applyVariables(hookDispatcherTemplate, entityVars)
    }

    // Hook classes
    if (/src\/Hook\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        const hookMatch = normPath.match(/\/Hook\/([A-Z][a-zA-Z0-9]*)\.php$/)
        entityVars.hookName = hookMatch?.[1] || "HookName"
        return applyVariables(hookTemplate, entityVars)
    }

    // Controller
    if (/src\/Controller\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        const ctrlMatch = normPath.match(/\/Controller\/([A-Z][a-zA-Z0-9]*)\.php$/)
        const ctrlName = ctrlMatch?.[1] || "Controller"
        return buildControllerPreview(entityVars, ctrlName, formValues)
    }

    // Grid/Form/ValueObject generic PHP files
    if (/src\/(Grid|Form|ValueObject|Uploader|Adapter|Domain|Exception)\//.test(normPath)) {
        const className = normPath.match(/\/([A-Z][a-zA-Z0-9]*)\.php$/)?.[1] || "Class"
        const ns = normPath.match(/src\/(.+)\/[^/]+\.php$/)?.[1]?.replace(/\//g, "\\\\") || "Src"
        return `<?php\ndeclare(strict_types=1);\n\nnamespace ${entityVars.AuthorName}\\\\${entityVars.ModuleName}\\\\${ns};\n\nclass ${className}\n{\n    // Implementation generated by PrestaShop Module Generator\n}`
    }

    // Main module file — ONLY match root-level modulename.php
    if (/^[a-z][a-z0-9_]*\.php$/.test(normPath)) {
        return buildMainModulePreview(entityVars, formValues)
    }

    return null
}
