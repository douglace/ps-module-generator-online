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

// ---------------------------------------------------------------------------
// Stub templates (simplified, representative previews)
// ---------------------------------------------------------------------------

const mainModuleTemplate = `<?php
declare(strict_types=1);

use {AuthorName}\\{ModuleName}\\Install\\Installer;

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

class {ModuleName} extends Module
{
    public function __construct()
    {
        $this->name = '{moduleName}';
        $this->version = '1.0.0';
        $this->author = '{authorName}';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans('{displayName}', [], 'Modules.{ModuleName}.Admin');
        $this->description = $this->trans('{description}', [], 'Modules.{ModuleName}.Admin');
    }
}`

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

    // composer.json
    if (normPath.endsWith("/composer.json") || normPath === "composer.json") {
        return applyVariables(composerTemplate, entityVars)
    }

    // Entity file
    if (/\/src\/Entity\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        return applyVariables(entityTemplate, entityVars)
    }

    // Command file
    if (/\/src\/Command\/Add[A-Z][a-zA-Z0-9]*Command\.php$/.test(normPath)) {
        return applyVariables(commandTemplate, entityVars)
    }

    // Repository file
    if (/\/src\/Repository\/[A-Z][a-zA-Z0-9]*Repository\.php$/.test(normPath)) {
        return applyVariables(repositoryTemplate, entityVars)
    }

    // API Resource file
    if (/\/src\/ApiPlatform\/Resources\/[A-Z][a-zA-Z0-9]*\.php$/.test(normPath)) {
        return applyVariables(apiResourceTemplate, entityVars)
    }

    // Main module file (root-level .php that is not inside src/)
    if (
        normPath.endsWith(".php") &&
        !normPath.includes("/src/") &&
        !normPath.includes("/config/") &&
        !normPath.includes("/views/")
    ) {
        return applyVariables(mainModuleTemplate, entityVars)
    }

    return null
}
