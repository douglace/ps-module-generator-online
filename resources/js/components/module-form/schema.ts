import { z } from "zod"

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

// Types de champs pour les sous-champs de repeater (pas de repeater imbriqué)
export const repeaterSubFieldTypes = [
    "date",
    "integer",
    "decimal",
    "string",
    "text",
    "html",
    "enum",
    "boolean",
] as const

// Modes de stockage pour les repeater fields
export const repeaterModes = ["sub_entity", "json"] as const

// Schéma pour un sous-champ de repeater
export const repeaterSubFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(repeaterSubFieldTypes),
    isMultilang: z.boolean().default(false),
    enumValues: z.string().optional(),
    isRequired: z.boolean().optional(),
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

// Schéma pour un champ d'entité
export const entityFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(fieldTypes),
    isMultilang: z.boolean().default(false),
    enumValues: z.string().optional(),
    isRequired: z.boolean().optional(),
    isUnique: z.boolean().optional(),
    isRichText: z.boolean().optional(),
    // Repeater-specific (only when type === 'repeater')
    repeaterMode: z.enum(repeaterModes).optional(),
    repeaterFields: z.array(repeaterSubFieldSchema).optional(),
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

// Layouts disponibles pour le front display hook
export const frontDisplayLayouts = ["list", "grid", "slider"] as const

// Schéma pour la configuration front display d'une entité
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
    // SEO
    hasSeoUrls: z.boolean().default(false),
    seoListSlug: z.string().optional(),
})

// Schéma pour une entité
export const entitySchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom de l'entité est requis"),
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
    // Import/Export CSV
    hasImportExport: z.boolean().optional(),
    importExportHasImport: z.boolean().default(true),
    importExportHasExport: z.boolean().default(true),
    importExportUniqueField: z.string().optional(),
})

// Schéma pour un champ de table (pas de repeater, les tables sont raw SQL)
export const tableFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(repeaterSubFieldTypes),
    enumValues: z.string().optional(),
})

// Schéma pour une table
export const tableSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom de la table est requis"),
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

// Schéma pour un champ de feature (pas de repeater sur les features natives)
export const featureFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(repeaterSubFieldTypes),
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

// Schéma pour un champ de configuration
export const configFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(configFieldTypes),
    isMultilang: z.boolean().default(false),
    isMultistore: z.boolean().default(false),
    enumValues: z.string().optional(),
})

// Schéma pour un controller admin
export const adminControllerSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du controller est requis"),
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

// Liste des hooks Prestashop prédéfinis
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
    "actionAuthentication",
    "actionCart",
    "actionCustomer",
    "actionOrder",
    "actionProduct",
] as const

// Schéma pour un endpoint AJAX
export const ajaxEndpointSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    context: z.enum(["admin", "front"]),
    method: z.enum(["GET", "POST"]).default("POST"),
    linkedEntity: z.string().optional(),
    description: z.string().optional(),
})

// Schéma pour un template email
export const emailTemplateSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    subject: z.string().min(1, "Le sujet est requis"),
    variables: z.array(z.object({
        name: z.string(),
        description: z.string().optional(),
    })).default([]),
})

// Schéma pour un cron job
export const cronJobSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    description: z.string().optional(),
    frequency: z.string().optional(),
})

// Schéma pour une commande console
export const consoleCommandSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    description: z.string().optional(),
    arguments: z.array(z.object({
        name: z.string(),
        description: z.string().optional(),
        required: z.boolean().default(false),
    })).default([]),
})

// Schéma pour un widget dashboard
export const dashboardWidgetSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom est requis"),
    type: z.enum(["counter", "recent_list", "chart"]),
    linkedEntity: z.string().optional(),
})

// Schéma pour le formulaire de module
export const moduleFormSchema = z.object({
    moduleName: z.string()
        .min(3, "Le nom du module doit comporter au moins 3 caractères")
        .regex(/^[a-zA-Z0-9_]+$/, "Le nom du module ne peut contenir que des lettres, chiffres et underscores"),
    authorName: z.string().min(1, "Le nom de l'auteur est requis"),
    displayName: z.string().min(3, "Le nom d'affichage doit comporter au moins 3 caractères").default(""),
    description: z.string().min(10, "La description doit comporter au moins 10 caractères").default(""),
    prestashopVersion: z.enum(["8", "9"]).default("9"),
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