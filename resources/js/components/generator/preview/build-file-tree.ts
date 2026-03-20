import type { ModuleFormValues, PrestashopVersion } from "@/components/generator/schema"
import type { FileTag, FileTreeNode, FileType } from "./types"

interface FlatFile {
    path: string
    tags?: FileTag[]
}

/**
 * Detect file type from extension.
 */
function detectFileType(filename: string): FileType | undefined {
    const ext = filename.split(".").pop()?.toLowerCase()
    switch (ext) {
        case "php":
            return "php"
        case "yml":
            return "yml"
        case "yaml":
            return "yaml"
        case "twig":
            return "twig"
        case "js":
            return "js"
        case "css":
            return "css"
        case "json":
            return "json"
        case "md":
            return "md"
        default:
            return undefined
    }
}

/**
 * Convert a PascalCase or camelCase name to kebab-case.
 */
function toKebabCase(str: string): string {
    return str
        .replace(/([a-z0-9])([A-Z])/g, "$1-$2")
        .replace(/([A-Z])([A-Z][a-z])/g, "$1-$2")
        .toLowerCase()
}

/**
 * Build a flat list of file paths with metadata based on form values.
 */
function buildFlatFileList(formValues: ModuleFormValues, version: PrestashopVersion): FlatFile[] {
    const files: FlatFile[] = []
    const { moduleName } = formValues

    if (!moduleName) return files

    // --- Always present ---
    files.push({ path: `${moduleName}.php` })
    files.push({ path: "composer.json" })
    files.push({ path: "README.md" })
    files.push({ path: "views/assets/css/app.css" })
    files.push({ path: "views/assets/js/app.js" })
    files.push({ path: "src/Install/Installer.php" })
    files.push({ path: "src/Install/Database.php" })

    // --- Conditional infrastructure ---
    const hasEntities = formValues.entities.some((e) => e.name)
    const hasAdminControllers = formValues.adminControllers.some((c) => c.name)
    const hasFrontControllers = formValues.frontControllers.some((c) => c.name)
    const hasHooksConfigured = formValues.hooks.some((h) => h.name)
    const hasFeaturesConfigured = formValues.features.some((f) => f.name)

    if (version === "9") {
        // V9 always needs config: autowire + auto-discovery in admin/services.yml
        files.push({ path: "config/common.yml" })
        files.push({ path: "config/routes.yml" })
        files.push({ path: "config/admin/services.yml" })
        if (hasFrontControllers) {
            files.push({ path: "config/front/services.yml" })
        }
    } else {
        // V8: only when there's actual content to configure
        const needsConfig = hasEntities || hasAdminControllers || hasFrontControllers || hasHooksConfigured || hasFeaturesConfigured
        if (needsConfig) {
            files.push({ path: "config/common.yml" })
            files.push({ path: "config/routes.yml" })
        }
        if (hasAdminControllers || hasEntities || hasFeaturesConfigured) {
            files.push({ path: "config/admin/services.yml" })
        }
        if (hasFrontControllers) {
            files.push({ path: "config/front/services.yml" })
        }
    }
    // --- Per entity ---
    for (const entity of formValues.entities) {
        if (!entity.name) continue
        const name = entity.name

        files.push({ path: `src/Entity/${name}.php`, tags: ["entity"] })
        if (entity.isMultilang) {
            files.push({ path: `src/Entity/${name}Lang.php`, tags: ["entity"] })
        }

        // CQRS commands
        files.push({ path: `src/Command/Add${name}Command.php`, tags: ["cqrs"] })
        files.push({ path: `src/Command/Edit${name}Command.php`, tags: ["cqrs"] })
        files.push({ path: `src/Command/Delete${name}Command.php`, tags: ["cqrs"] })
        files.push({ path: `src/Command/BulkDelete${name}Command.php`, tags: ["cqrs"] })

        // CQRS command handlers
        files.push({ path: `src/CommandHandler/Add${name}CommandHandler.php`, tags: ["cqrs"] })
        files.push({ path: `src/CommandHandler/Edit${name}CommandHandler.php`, tags: ["cqrs"] })
        files.push({ path: `src/CommandHandler/Delete${name}CommandHandler.php`, tags: ["cqrs"] })
        files.push({ path: `src/CommandHandler/BulkDelete${name}CommandHandler.php`, tags: ["cqrs"] })

        // CQRS queries
        files.push({ path: `src/Query/Get${name}State.php`, tags: ["cqrs"] })
        files.push({ path: `src/QueryHandler/Get${name}StateHandler.php`, tags: ["cqrs"] })

        // Repository, ValueObject
        files.push({ path: `src/Repository/${name}Repository.php`, tags: ["entity"] })
        files.push({ path: `src/ValueObject/${name}Id.php` })

        // Grid
        files.push({ path: "src/Grid/Definition/DefinitionFactory.php" })
        files.push({ path: "src/Grid/Data/Factory/GridDataFactory.php" })
        files.push({ path: "src/Grid/Filters/Filters.php" })
        files.push({ path: "src/Grid/Query/QueryBuilder.php" })

        // Form
        files.push({ path: `src/Form/Type/${name}FormType.php` })
        files.push({ path: `src/Form/Provider/${name}FormDataProvider.php` })
        files.push({ path: `src/Form/DataHandler/${name}FormDataHandler.php` })

        // If entity has a field named "active"
        const hasActiveField = entity.fields.some((f) => f.name === "active")
        if (hasActiveField) {
            files.push({ path: `src/Command/Toggle${name}Command.php`, tags: ["cqrs"] })
            files.push({ path: `src/Command/BulkEnable${name}Command.php`, tags: ["cqrs"] })
            files.push({ path: `src/Command/BulkDisable${name}Command.php`, tags: ["cqrs"] })
            files.push({ path: `src/CommandHandler/Toggle${name}CommandHandler.php`, tags: ["cqrs"] })
            files.push({ path: `src/CommandHandler/BulkEnable${name}CommandHandler.php`, tags: ["cqrs"] })
            files.push({ path: `src/CommandHandler/BulkDisable${name}CommandHandler.php`, tags: ["cqrs"] })
        }

        // If entity has sort position
        if (entity.hasSortPosition) {
            files.push({ path: `src/Command/Update${name}PositionCommand.php`, tags: ["cqrs"] })
            files.push({ path: `src/CommandHandler/Update${name}PositionCommandHandler.php`, tags: ["cqrs"] })
        }

        // If entity has main image
        if (entity.hasMainImage) {
            files.push({ path: "src/Uploader/CustomImageUploader.php" })
        }

        // If entity exposes API and version is 9
        if (entity.exposeApi && version === "9") {
            files.push({ path: `src/ApiPlatform/Resources/${name}.php`, tags: ["api"] })
            files.push({ path: `src/Query/Get${name}ForEditing.php`, tags: ["api"] })
            files.push({ path: `src/QueryHandler/Get${name}ForEditingHandler.php`, tags: ["api"] })
        }
    }

    // --- Per admin controller ---
    for (const ctrl of formValues.adminControllers) {
        if (!ctrl.name) continue
        const name = ctrl.name
        const lowerName = name.toLowerCase()

        files.push({ path: `src/Controller/${name}.php` })
        files.push({ path: `views/templates/admin/${lowerName}.grid.html.twig` })
        files.push({ path: `views/templates/admin/${lowerName}_create.html.twig` })
        files.push({ path: `views/templates/admin/${lowerName}.form.html.twig` })

        if (ctrl.linkedToEntity && ctrl.entityId) {
            const linkedEntity = formValues.entities.find((e) => e.id === ctrl.entityId)
            if (linkedEntity?.name) {
                const entitySnake = toKebabCase(linkedEntity.name)
                files.push({ path: `config/routes/${entitySnake}.yml` })
            }
        }

        if (ctrl.isConfigController) {
            files.push({ path: `src/Form/Type/${name}Type.php` })
            files.push({ path: `src/Form/Provider/${name}FormDataProvider.php` })
            files.push({ path: `src/Form/Data/${name}FormData.php` })
            files.push({ path: "views/templates/admin/configure.twig" })
        }
    }

    // --- Per front controller ---
    for (const ctrl of formValues.frontControllers) {
        if (!ctrl.name) continue
        const lowerName = ctrl.name.toLowerCase()

        files.push({ path: `controllers/front/${lowerName}.php` })
        files.push({ path: `views/templates/front/${lowerName}.twig` })
    }

    // --- Per hook ---
    let hasAnyHook = false
    for (const hook of formValues.hooks) {
        if (!hook.name) continue
        hasAnyHook = true

        const hookName = hook.name
        const kebabName = toKebabCase(hookName)

        files.push({ path: `src/Hook/${hookName}.php`, tags: ["hook"] })
        files.push({ path: `views/templates/hook/${kebabName}.twig` })
    }

    if (hasAnyHook) {
        files.push({ path: "src/HookDispatcher.php", tags: ["hook"] })
        files.push({ path: "src/Hook/AbstractHook.php", tags: ["hook"] })
    }

    // --- Per feature ---
    for (const feature of formValues.features) {
        if (!feature.name) continue

        files.push({ path: "src/Domain/Custom/Product/Command/CustomProductCommand.php", tags: ["cqrs"] })
        files.push({
            path: "src/Domain/Custom/Product/CommandHandler/CustomProductCommandHandler.php",
            tags: ["cqrs"],
        })
        files.push({ path: "src/Entity/CustomProduct.php", tags: ["entity"] })
        files.push({ path: "src/Entity/CustomProductLang.php", tags: ["entity"] })
        files.push({ path: "src/Form/Modifier/ProductFormModifier.php" })
        files.push({ path: "src/Form/Type/CustomProductTabType.php" })
        files.push({ path: "src/Hook/CustomProductHook.php", tags: ["hook"] })
        files.push({ path: "src/Repository/CustomProductRepository.php", tags: ["entity"] })
    }

    // Deduplicate by path, merging tags
    const seen = new Map<string, FlatFile>()
    for (const file of files) {
        const existing = seen.get(file.path)
        if (existing) {
            if (file.tags) {
                const mergedTags = new Set([...(existing.tags ?? []), ...file.tags])
                existing.tags = [...mergedTags] as FileTag[]
            }
        } else {
            seen.set(file.path, { ...file })
        }
    }

    return [...seen.values()]
}

/**
 * Convert a flat list of file paths into a nested tree structure.
 */
function buildNestedTree(flatFiles: FlatFile[]): FileTreeNode[] {
    const root: FileTreeNode[] = []

    for (const file of flatFiles) {
        const parts = file.path.split("/")
        let currentLevel = root

        for (let i = 0; i < parts.length; i++) {
            const part = parts[i]
            const isFile = i === parts.length - 1

            let existing = currentLevel.find((node) => node.name === part)

            if (!existing) {
                const currentPath = parts.slice(0, i + 1).join("/")
                if (isFile) {
                    const node: FileTreeNode = {
                        name: part,
                        path: currentPath,
                        type: "file",
                        fileType: detectFileType(part),
                        tags: file.tags,
                    }
                    currentLevel.push(node)
                } else {
                    const node: FileTreeNode = {
                        name: part,
                        path: currentPath,
                        type: "folder",
                        children: [],
                    }
                    currentLevel.push(node)
                    existing = node
                }
            }

            if (!isFile && existing) {
                currentLevel = existing.children!
            }
        }
    }

    return root
}

/**
 * Sort tree nodes: folders first, then files, both alphabetically.
 */
function sortTree(nodes: FileTreeNode[]): FileTreeNode[] {
    return nodes
        .map((node) => {
            if (node.type === "folder" && node.children) {
                return { ...node, children: sortTree(node.children) }
            }
            return node
        })
        .sort((a, b) => {
            if (a.type !== b.type) {
                return a.type === "folder" ? -1 : 1
            }
            return a.name.localeCompare(b.name)
        })
}

/**
 * Build a file tree from module form values.
 *
 * Pure function that:
 * 1. Builds a flat list of file paths with metadata
 * 2. Converts to nested tree structure
 * 3. Sorts: folders first, then files, both alphabetically
 */
export function buildFileTree(formValues: ModuleFormValues, version: PrestashopVersion): FileTreeNode[] {
    const flatFiles = buildFlatFileList(formValues, version)
    const tree = buildNestedTree(flatFiles)
    return sortTree(tree)
}

/**
 * Recursively count file and folder nodes in a tree.
 */
export function countFiles(tree: FileTreeNode[]): { files: number; folders: number } {
    let files = 0
    let folders = 0

    for (const node of tree) {
        if (node.type === "file") {
            files++
        } else {
            folders++
            if (node.children) {
                const childCounts = countFiles(node.children)
                files += childCounts.files
                folders += childCounts.folders
            }
        }
    }

    return { files, folders }
}
