import type { ModuleFormValues } from "@/components/generator/schema"

export type TemplateVersion = "8" | "9" | "both"
export type TemplateCategory =
    | "starter"
    | "content"
    | "commerce"
    | "integration"
    | "advanced"
export type TemplateComplexity = "simple" | "moderate" | "complex"

export interface TemplateMetadata {
    id: string
    name: string
    description: string
    icon: string
    version: TemplateVersion
    category: TemplateCategory
    complexity: TemplateComplexity
    tags: string[]
    highlights: string[]
}

export interface Template {
    metadata: TemplateMetadata
    build: () => ModuleFormValues
}
