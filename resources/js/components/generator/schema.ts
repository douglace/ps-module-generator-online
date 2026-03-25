import { z } from "zod"

// Regex patterns for validation
const phpIdentifierRegex = /^[a-zA-Z_][a-zA-Z0-9_]*$/
const pascalCaseRegex = /^[A-Z][a-zA-Z0-9]*$/
const snakeCaseRegex = /^[a-z][a-z0-9_]*$/
const lowercaseModuleRegex = /^[a-z][a-z0-9_]*$/
const hookNameRegex = /^(display|action)[A-Z][a-zA-Z0-9]*$/

// Type de champ pour les entités et les tables
export const fieldTypes = [
    "date",
    "integer",
    "decimal",
    "string",
    "text",
    "html",
    "enum",
    "boolean",
    "repeater",
] as const

// Types de champs sans repeater (pour tables, features, sous-champs repeater)
export const baseFieldTypes = [
    "date",
    "integer",
    "decimal",
    "string",
    "text",
    "html",
    "enum",
    "boolean",
] as const

// Modes de stockage repeater
export const repeaterModes = ["sub_entity", "json"] as const

// Schéma pour un sous-champ de repeater
export const repeaterSubFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis").regex(phpIdentifierRegex, "Identifiant PHP valide"),
    type: z.enum(baseFieldTypes),
    isMultilang: z.boolean().default(false),
    enumValues: z.string().optional(),
    isRequired: z.boolean().optional(),
})

// Types de relations entre entités
export const relationTypes = ["many_to_one", "many_to_many"] as const

// Schéma pour une relation entre entités
export const entityRelationSchema = z.object({
    id: z.string(),
    targetEntity: z.string().min(1, "L'entité cible est requise"),
    type: z.enum(relationTypes),
    fieldName: z.string().min(1, "Le nom du champ est requis"),
    inversedBy: z.string().optional(),
})

// Layouts front display
export const frontDisplayLayouts = ["list", "grid", "slider"] as const

// Schéma front display
export const frontDisplaySchema = z.object({
    hasHookDisplay: z.boolean().default(false),
    hookDisplayLayout: z.enum(frontDisplayLayouts).default("list"),
    hookDisplayLimit: z.number().default(5),
    hookDisplayShowImage: z.boolean().default(true),
    hasDedicatedPage: z.boolean().default(false),
    dedicatedPagePagination: z.boolean().default(true),
    dedicatedPageItemsPerPage: z.number().default(12),
    hasWidget: z.boolean().default(false),
    widgetCacheTtl: z.number().default(3600),
    hasSeoUrls: z.boolean().default(false),
    seoListSlug: z.string().optional(),
})

// Schéma AJAX endpoint
export const ajaxEndpointSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    context: z.enum(["admin", "front"]),
    method: z.enum(["GET", "POST"]).default("POST"),
    linkedEntity: z.string().optional(),
    description: z.string().optional(),
})

// Schéma email template
export const emailTemplateSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    subject: z.string().min(1, "Le sujet est requis"),
    variables: z.array(z.object({ name: z.string(), description: z.string().optional() })).default([]),
})

// Schéma cron job
export const cronJobSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    description: z.string().optional(),
    frequency: z.string().optional(),
})

// Schéma commande console
export const consoleCommandSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    description: z.string().optional(),
    arguments: z.array(z.object({ name: z.string(), description: z.string().optional(), required: z.boolean().default(false) })).default([]),
})

// Schéma dashboard widget
export const dashboardWidgetSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    type: z.enum(["counter", "recent_list", "chart"]),
    linkedEntity: z.string().optional(),
})

// Types de champs pour les controllers de configuration
export const configFieldTypes = [
    "string",
    "text",
    "html",
    "integer",
    "decimal",
    "enum",
    "boolean",
    "image",
] as const

// B1: Schéma pour un champ d'entité — name must be a valid PHP identifier
export const entityFieldSchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom du champ est requis")
        .regex(phpIdentifierRegex, "Doit être un identifiant PHP valide (lettres, chiffres, _ ; ne commence pas par un chiffre)"),
    type: z.enum(fieldTypes),
    isMultilang: z.boolean().default(false),
    // B4: enum values handled in superRefine
    enumValues: z.string().optional(),
    isRequired: z.boolean().optional(),
    isUnique: z.boolean().optional(),
    isRichText: z.boolean().optional(),
    // Repeater-specific (only when type === 'repeater')
    repeaterMode: z.enum(repeaterModes).optional(),
    repeaterFields: z.array(repeaterSubFieldSchema).optional(),
})

// B2: Schéma pour une entité — name must be PascalCase
export const entitySchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom de l'entité est requis")
        .regex(pascalCaseRegex, "Doit être en PascalCase (ex: MonEntite)"),
    isMultilang: z.boolean().default(false),
    isMultistore: z.boolean().default(false),
    hasMainImage: z.boolean().optional(),
    hasImageGallery: z.boolean().optional(),
    galleryHasLegend: z.boolean().optional(),
    hasSortPosition: z.boolean().optional(),
    exposeApi: z.boolean().optional().default(false),
    apiGet: z.boolean().optional().default(true),
    apiCreate: z.boolean().optional().default(true),
    apiUpdate: z.boolean().optional().default(true),
    apiDelete: z.boolean().optional().default(true),
    fields: z.array(entityFieldSchema).default([]),
    relations: z.array(entityRelationSchema).default([]),
    frontDisplay: frontDisplaySchema.optional(),
    hasImportExport: z.boolean().optional(),
})

// B1: Schéma pour un champ de table (pas de repeater)
export const tableFieldSchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom du champ est requis")
        .regex(phpIdentifierRegex, "Doit être un identifiant PHP valide"),
    type: z.enum(baseFieldTypes),
    enumValues: z.string().optional(),
})

// B8: Schéma pour une table — name must be snake_case
export const tableSchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom de la table est requis")
        .regex(snakeCaseRegex, "Doit être en snake_case (ex: ma_table)"),
    fields: z.array(tableFieldSchema).default([]),
})

// Types de pages/entités Prestashop natives pour les features
export const pageTypes = [
    "product",
    "order",
    "customer",
    "category",
    "cart",
] as const

// B1: Schéma pour un champ de feature (pas de repeater)
export const featureFieldSchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom du champ est requis")
        .regex(phpIdentifierRegex, "Doit être un identifiant PHP valide"),
    type: z.enum(baseFieldTypes),
    enumValues: z.string().optional(),
    isRichText: z.boolean().optional(),
    isLangField: z.boolean().optional(),
})

// Schéma pour une feature
export const featureSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom de la feature est requis"),
    pageType: z.enum(pageTypes),
    isMultistore: z.boolean().default(false),
    fields: z.array(featureFieldSchema).default([]),
})

// B1: Schéma pour un champ de configuration
export const configFieldSchema = z.object({
    id: z.string(),
    name: z.string()
        .min(1, "Le nom du champ est requis")
        .regex(phpIdentifierRegex, "Doit être un identifiant PHP valide"),
    type: z.enum(configFieldTypes),
    isMultilang: z.boolean().default(false),
    isMultistore: z.boolean().default(false),
    enumValues: z.string().optional(),
})

// Schéma pour un controller admin
export const adminControllerSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du controller est requis"),
    sidebarTitle: z.string().optional(),
    headerTitle: z.string().optional(),
    linkedToEntity: z.boolean().default(false),
    entityId: z.string().optional(),
    isConfigController: z.boolean().default(false),
    configFields: z.array(configFieldSchema).default([]),
})

// Schéma pour un controller front
export const frontControllerSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du controller est requis"),
    linkedToEntity: z.boolean().default(false),
    entityId: z.string().optional(),
})

// Schéma pour un hook
export const hookSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du hook est requis"),
    isCustom: z.boolean().default(false),
    displayEntity: z.boolean().default(false),
    entityId: z.string().optional(),
})

// D5: Liste des hooks Prestashop prédéfinis — mise à jour pour PS 8+
export const prestashopHooks = [
    "displayHeader",
    "displayFooter",
    "displayHome",
    "displayNav",
    "displayLeftColumn",
    "displayRightColumn",
    "displayTop",
    "displayBeforeBodyClosingTag",
    "displayBackOfficeHeader",
    "displayBackOfficeTop",
    "displayBackOfficeFooter",
    "displayAdminProductsMainStepLeftColumnMiddle",
    "displayAdminProductsMainStepLeftColumnBottom",
    "displayAdminProductsExtra",
    "displayAdminProductsShippingStepBottom",
    "displayDashboardTop",
    "displayDashboardToolbarTopMenu",
    "displayOrderConfirmation",
    "displayOrderDetail",
    "displayProductAdditionalInfo",
    "displayProductListReviews",
    "displayShoppingCart",
    "displayShoppingCartFooter",
    "displayCustomerAccount",
    "actionAuthentication",
    "actionCart",
    "actionCustomer",
    "actionOrder",
    "actionProduct",
    "actionAdminControllerSetMedia",
    "actionFrontControllerSetMedia",
    "actionObjectUpdateAfter",
    "actionObjectDeleteAfter",
    "actionValidateOrder",
] as const

// B3: Schéma pour le formulaire de module — moduleName must be lowercase
export const moduleFormSchema = z.object({
    moduleName: z.string()
        .min(3, "Le nom du module doit comporter au moins 3 caractères")
        .regex(lowercaseModuleRegex, "Le nom du module doit commencer par une lettre minuscule et ne contenir que des lettres minuscules, chiffres et underscores"),
    authorName: z.string().min(1, "Le nom de l'auteur est requis"),
    displayName: z.string().min(3, "Le nom d'affichage doit comporter au moins 3 caractères").default(""),
    description: z.string().min(10, "La description doit comporter au moins 10 caractères").default(""),
    prestashopVersion: z.enum(["8", "9"]).default("9"),
    hasWelcomePage: z.boolean().default(true),
    entities: z.array(entitySchema).min(0).default([]),
    adminControllers: z.array(adminControllerSchema).min(0).default([]),
    frontControllers: z.array(frontControllerSchema).min(0).default([]),
    tables: z.array(tableSchema).min(0).default([]),
    hooks: z.array(hookSchema).min(0).default([]),
    features: z.array(featureSchema).min(0).default([]),
    ajaxEndpoints: z.array(ajaxEndpointSchema).min(0).default([]),
    emailTemplates: z.array(emailTemplateSchema).min(0).default([]),
    cronJobs: z.array(cronJobSchema).min(0).default([]),
    consoleCommands: z.array(consoleCommandSchema).min(0).default([]),
    dashboardWidgets: z.array(dashboardWidgetSchema).min(0).default([]),
}).superRefine((data, ctx) => {
    const entityIds = data.entities.map(e => e.id)

    // B4: Enum fields must have enumValues
    const validateEnumFields = (
        fields: Array<{ type: string; enumValues?: string; name: string }>,
        basePath: string,
    ) => {
        fields.forEach((field, i) => {
            if (field.type === "enum" && (!field.enumValues || field.enumValues.trim() === "")) {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    message: "Les valeurs enum sont requises pour un champ de type enum",
                    path: [...basePath.split("."), String(i), "enumValues"],
                })
            }
        })
    }

    data.entities.forEach((entity, i) => {
        validateEnumFields(entity.fields, `entities.${i}.fields`)
    })
    data.tables.forEach((table, i) => {
        validateEnumFields(table.fields, `tables.${i}.fields`)
    })
    data.features.forEach((feature, i) => {
        validateEnumFields(feature.fields, `features.${i}.fields`)
    })
    data.adminControllers.forEach((ctrl, i) => {
        if (ctrl.isConfigController) {
            validateEnumFields(ctrl.configFields, `adminControllers.${i}.configFields`)
        }
    })

    // B5: Referential integrity — entityId must reference an existing entity
    data.adminControllers.forEach((ctrl, i) => {
        if (ctrl.linkedToEntity && ctrl.entityId && !entityIds.includes(ctrl.entityId)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: "L'entité référencée n'existe pas",
                path: ["adminControllers", i, "entityId"],
            })
        }
    })
    data.frontControllers.forEach((ctrl, i) => {
        if (ctrl.linkedToEntity && ctrl.entityId && !entityIds.includes(ctrl.entityId)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: "L'entité référencée n'existe pas",
                path: ["frontControllers", i, "entityId"],
            })
        }
    })
    data.hooks.forEach((hook, i) => {
        if (hook.displayEntity && hook.entityId && !entityIds.includes(hook.entityId)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: "L'entité référencée n'existe pas",
                path: ["hooks", i, "entityId"],
            })
        }
    })

    // B6: No duplicate names
    const entityNames = data.entities.map(e => e.name).filter(Boolean)
    const seen = new Set<string>()
    entityNames.forEach((name, i) => {
        if (seen.has(name)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: `Le nom d'entité "${name}" est en doublon`,
                path: ["entities", data.entities.findIndex((e, idx) => idx > 0 && e.name === name && entityNames.indexOf(name) !== idx), "name"],
            })
        }
        seen.add(name)
    })

    const tableNames = data.tables.map(t => t.name).filter(Boolean)
    const seenTables = new Set<string>()
    tableNames.forEach((name) => {
        if (seenTables.has(name)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: `Le nom de table "${name}" est en doublon`,
                path: ["tables"],
            })
        }
        seenTables.add(name)
    })

    const hookNames = data.hooks.map(h => h.name).filter(Boolean)
    const seenHooks = new Set<string>()
    hookNames.forEach((name) => {
        if (seenHooks.has(name)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: `Le nom de hook "${name}" est en doublon`,
                path: ["hooks"],
            })
        }
        seenHooks.add(name)
    })

    // B7: Custom hook names must follow PrestaShop convention
    data.hooks.forEach((hook, i) => {
        if (hook.isCustom && hook.name && !hookNameRegex.test(hook.name)) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                message: "Le nom du hook custom doit commencer par 'display' ou 'action' suivi de PascalCase (ex: displayMonHook)",
                path: ["hooks", i, "name"],
            })
        }
    })
})

// Type pour le formulaire de module
export type ModuleFormValues = z.infer<typeof moduleFormSchema>
export type EntityField = z.infer<typeof entityFieldSchema>
export type Entity = z.infer<typeof entitySchema>
export type TableField = z.infer<typeof tableFieldSchema>
export type Table = z.infer<typeof tableSchema>
export type ConfigField = z.infer<typeof configFieldSchema>
export type AdminController = z.infer<typeof adminControllerSchema>
export type FrontController = z.infer<typeof frontControllerSchema>
export type Hook = z.infer<typeof hookSchema>
export type FeatureField = z.infer<typeof featureFieldSchema>
export type Feature = z.infer<typeof featureSchema>
export type PageType = typeof pageTypes[number]
export type PrestashopVersion = "8" | "9"
export type RepeaterSubField = z.infer<typeof repeaterSubFieldSchema>
export type RepeaterMode = typeof repeaterModes[number]
export type EntityRelation = z.infer<typeof entityRelationSchema>
export type RelationType = typeof relationTypes[number]
export type FrontDisplay = z.infer<typeof frontDisplaySchema>
export type FrontDisplayLayout = typeof frontDisplayLayouts[number]
export type AjaxEndpoint = z.infer<typeof ajaxEndpointSchema>
export type EmailTemplate = z.infer<typeof emailTemplateSchema>
export type CronJob = z.infer<typeof cronJobSchema>
export type ConsoleCommand = z.infer<typeof consoleCommandSchema>
export type DashboardWidget = z.infer<typeof dashboardWidgetSchema>
