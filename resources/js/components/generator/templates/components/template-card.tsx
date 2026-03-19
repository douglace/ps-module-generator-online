import { icons } from "lucide-react"

import { cn } from "@/lib/utils"
import type { Template } from "../types"
import { TemplateVersionBadge } from "./template-version-badge"
import { TemplateComplexityBadge } from "./template-complexity-badge"

interface TemplateCardProps {
    template: Template
    onClick: () => void
}

function LucideIcon({
    name,
    className,
}: {
    name: string
    className?: string
}) {
    const Icon = icons[name as keyof typeof icons]
    if (!Icon) return null
    return <Icon className={className} />
}

function getStats(template: Template) {
    const values = template.build()
    const parts: string[] = []
    if (values.entities.length > 0)
        parts.push(
            `${values.entities.length} entité${values.entities.length > 1 ? "s" : ""}`,
        )
    if (values.adminControllers.length + values.frontControllers.length > 0) {
        const total =
            values.adminControllers.length + values.frontControllers.length
        parts.push(`${total} ctrl`)
    }
    if (values.hooks.length > 0)
        parts.push(
            `${values.hooks.length} hook${values.hooks.length > 1 ? "s" : ""}`,
        )
    if (values.tables.length > 0)
        parts.push(
            `${values.tables.length} table${values.tables.length > 1 ? "s" : ""}`,
        )
    if (values.features.length > 0)
        parts.push(
            `${values.features.length} feature${values.features.length > 1 ? "s" : ""}`,
        )
    return parts.join(" · ")
}

export function TemplateCard({ template, onClick }: TemplateCardProps) {
    const { metadata } = template
    const stats = getStats(template)

    return (
        <button
            type="button"
            onClick={onClick}
            className={cn(
                "flex flex-col gap-3 rounded-lg border border-zinc-800 bg-zinc-900/50 p-4 text-left transition-colors",
                "hover:border-violet-500/50 hover:bg-violet-500/5",
                "focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950",
            )}
        >
            <div className="flex items-start gap-3">
                <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-zinc-800 text-zinc-400">
                    <LucideIcon name={metadata.icon} className="h-5 w-5" />
                </div>
                <div className="min-w-0 flex-1">
                    <h3 className="text-sm font-semibold text-white">
                        {metadata.name}
                    </h3>
                    <p className="mt-0.5 line-clamp-2 text-xs text-zinc-400">
                        {metadata.description}
                    </p>
                </div>
            </div>

            <div className="flex flex-wrap items-center gap-1.5">
                <TemplateVersionBadge version={metadata.version} />
                <TemplateComplexityBadge complexity={metadata.complexity} />
                {stats && (
                    <span className="text-[10px] text-zinc-500">{stats}</span>
                )}
            </div>
        </button>
    )
}
