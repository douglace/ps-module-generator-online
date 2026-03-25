import { starterTemplates } from "./definitions/starter-templates"
import { contentTemplates } from "./definitions/content-templates"
import { commerceTemplates } from "./definitions/commerce-templates"
import { integrationTemplates } from "./definitions/integration-templates"
import { advancedTemplates } from "./definitions/advanced-templates"
import { extendedTemplates } from "./definitions/extended-templates"
import type {
    Template,
    TemplateCategory,
    TemplateComplexity,
    TemplateVersion,
} from "./types"

export const templates: Template[] = [
    ...starterTemplates,
    ...contentTemplates,
    ...commerceTemplates,
    ...integrationTemplates,
    ...advancedTemplates,
    ...extendedTemplates,
]

export function getTemplateById(id: string): Template | undefined {
    return templates.find((t) => t.metadata.id === id)
}

export interface TemplateFilters {
    search?: string
    category?: TemplateCategory | "all"
    version?: TemplateVersion
    complexity?: TemplateComplexity
}

export function filterTemplates(filters: TemplateFilters): Template[] {
    return templates.filter((t) => {
        const meta = t.metadata

        if (filters.search) {
            const q = filters.search.toLowerCase()
            const match =
                meta.name.toLowerCase().includes(q) ||
                meta.description.toLowerCase().includes(q) ||
                meta.tags.some((tag) => tag.toLowerCase().includes(q))
            if (!match) return false
        }

        if (filters.category && filters.category !== "all") {
            if (meta.category !== filters.category) return false
        }

        if (filters.version) {
            if (
                meta.version !== "both" &&
                meta.version !== filters.version
            ) {
                return false
            }
        }

        if (filters.complexity) {
            if (meta.complexity !== filters.complexity) return false
        }

        return true
    })
}

export interface CategoryInfo {
    id: TemplateCategory | "all"
    label: string
    count: number
}

export function getCategories(filtered: Template[]): CategoryInfo[] {
    const counts: Record<string, number> = {}
    for (const t of filtered) {
        counts[t.metadata.category] =
            (counts[t.metadata.category] || 0) + 1
    }

    return [
        { id: "all", label: "Tous", count: filtered.length },
        { id: "starter", label: "Starter", count: counts["starter"] || 0 },
        { id: "content", label: "Contenu", count: counts["content"] || 0 },
        {
            id: "commerce",
            label: "Commerce",
            count: counts["commerce"] || 0,
        },
        {
            id: "integration",
            label: "Intégration",
            count: counts["integration"] || 0,
        },
        {
            id: "advanced",
            label: "Avancé",
            count: counts["advanced"] || 0,
        },
    ]
}
