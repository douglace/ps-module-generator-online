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
] as const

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
})

// Schéma pour une entité
export const entitySchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom de l'entité est requis"),
    isMultilang: z.boolean().default(false),
    isMultistore: z.boolean().default(false),
    hasMainImage: z.boolean().optional(),
    hasSortPosition: z.boolean().optional(),
    exposeApi: z.boolean().optional().default(false),
    apiGet: z.boolean().optional().default(true),
    apiCreate: z.boolean().optional().default(true),
    apiUpdate: z.boolean().optional().default(true),
    apiDelete: z.boolean().optional().default(true),
    fields: z.array(entityFieldSchema).default([]),
})

// Schéma pour un champ de table
export const tableFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(fieldTypes),
    enumValues: z.string().optional(),
})

// Schéma pour une table
export const tableSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom de la table est requis"),
    fields: z.array(tableFieldSchema).default([]),
})

// Types de pages Prestashop pour les features
export const pageTypes = [
    "product",
    // "category",
    // "brand",
    // "supplier",
] as const

// Schéma pour un champ de feature
export const featureFieldSchema = z.object({
    id: z.string(),
    name: z.string().min(1, "Le nom du champ est requis"),
    type: z.enum(fieldTypes),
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