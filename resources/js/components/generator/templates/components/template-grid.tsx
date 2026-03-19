import type { Template } from "../types"
import { TemplateCard } from "./template-card"

interface TemplateGridProps {
    templates: Template[]
    onSelect: (template: Template) => void
}

export function TemplateGrid({ templates, onSelect }: TemplateGridProps) {
    if (templates.length === 0) {
        return (
            <div className="flex flex-1 items-center justify-center py-12">
                <p className="text-sm text-zinc-500">
                    Aucun template ne correspond aux filtres.
                </p>
            </div>
        )
    }

    return (
        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {templates.map((template) => (
                <TemplateCard
                    key={template.metadata.id}
                    template={template}
                    onClick={() => onSelect(template)}
                />
            ))}
        </div>
    )
}
