import { icons, ArrowLeft, Check } from "lucide-react"

import { cn } from "@/lib/utils"
import { Button } from "@/components/ui/button"
import { Separator } from "@/components/ui/separator"
import type { Template } from "../types"
import { TemplateVersionBadge } from "./template-version-badge"
import { TemplateComplexityBadge } from "./template-complexity-badge"

interface TemplateDetailProps {
    template: Template
    onBack: () => void
    onApply: () => void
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

function StatBadge({
    label,
    count,
}: {
    label: string
    count: number
}) {
    if (count === 0) return null
    return (
        <span className="inline-flex items-center gap-1 rounded-md bg-zinc-800 px-2 py-1 text-xs text-zinc-300">
            <span className="font-medium text-white">{count}</span>
            {label}
        </span>
    )
}

export function TemplateDetail({
    template,
    onBack,
    onApply,
}: TemplateDetailProps) {
    const { metadata } = template
    const values = template.build()

    const entityNames = values.entities.map((e) => e.name)
    const adminCtrlNames = values.adminControllers.map((c) => c.name)
    const frontCtrlNames = values.frontControllers.map((c) => c.name)
    const hookNames = values.hooks.map((h) => h.name)
    const tableNames = values.tables.map((t) => t.name)
    const featureNames = values.features.map((f) => f.name)

    return (
        <div className="flex min-h-0 flex-1 flex-col">
            <div className="flex items-center gap-2 border-b border-zinc-800 px-4 py-3">
                <Button
                    variant="ghost"
                    size="icon"
                    onClick={onBack}
                    className="h-7 w-7 text-zinc-400 hover:text-white"
                >
                    <ArrowLeft className="h-4 w-4" />
                </Button>
                <span className="text-sm text-zinc-400">
                    Retour aux templates
                </span>
            </div>

            <div className="min-h-0 flex-1 overflow-y-auto p-6">
                <div className="flex items-start gap-4">
                    <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-zinc-800 text-zinc-400">
                        <LucideIcon
                            name={metadata.icon}
                            className="h-7 w-7"
                        />
                    </div>
                    <div>
                        <h2 className="text-lg font-semibold text-white">
                            {metadata.name}
                        </h2>
                        <p className="mt-1 text-sm text-zinc-400">
                            {metadata.description}
                        </p>
                        <div className="mt-3 flex gap-2">
                            <TemplateVersionBadge
                                version={metadata.version}
                            />
                            <TemplateComplexityBadge
                                complexity={metadata.complexity}
                            />
                        </div>
                    </div>
                </div>

                <Separator className="my-6 bg-zinc-800" />

                <div>
                    <h3 className="mb-3 text-sm font-medium text-zinc-300">
                        Ce template crée
                    </h3>
                    <ul className="space-y-2">
                        {metadata.highlights.map((highlight) => (
                            <li
                                key={highlight}
                                className="flex items-start gap-2 text-sm text-zinc-400"
                            >
                                <Check className="mt-0.5 h-3.5 w-3.5 shrink-0 text-violet-400" />
                                {highlight}
                            </li>
                        ))}
                    </ul>
                </div>

                <Separator className="my-6 bg-zinc-800" />

                <div>
                    <h3 className="mb-3 text-sm font-medium text-zinc-300">
                        Statistiques
                    </h3>
                    <div className="flex flex-wrap gap-2">
                        <StatBadge
                            label="entités"
                            count={values.entities.length}
                        />
                        <StatBadge
                            label="admin ctrl"
                            count={values.adminControllers.length}
                        />
                        <StatBadge
                            label="front ctrl"
                            count={values.frontControllers.length}
                        />
                        <StatBadge
                            label="hooks"
                            count={values.hooks.length}
                        />
                        <StatBadge
                            label="tables"
                            count={values.tables.length}
                        />
                        <StatBadge
                            label="features"
                            count={values.features.length}
                        />
                    </div>
                </div>

                {entityNames.length > 0 && (
                    <>
                        <Separator className="my-6 bg-zinc-800" />
                        <DetailSection title="Entités" items={entityNames} />
                    </>
                )}

                {(adminCtrlNames.length > 0 ||
                    frontCtrlNames.length > 0) && (
                    <>
                        <Separator className="my-6 bg-zinc-800" />
                        <DetailSection
                            title="Controllers"
                            items={[
                                ...adminCtrlNames.map(
                                    (n) => `${n} (admin)`,
                                ),
                                ...frontCtrlNames.map(
                                    (n) => `${n} (front)`,
                                ),
                            ]}
                        />
                    </>
                )}

                {hookNames.length > 0 && (
                    <>
                        <Separator className="my-6 bg-zinc-800" />
                        <DetailSection title="Hooks" items={hookNames} />
                    </>
                )}

                {tableNames.length > 0 && (
                    <>
                        <Separator className="my-6 bg-zinc-800" />
                        <DetailSection title="Tables" items={tableNames} />
                    </>
                )}

                {featureNames.length > 0 && (
                    <>
                        <Separator className="my-6 bg-zinc-800" />
                        <DetailSection
                            title="Features"
                            items={featureNames}
                        />
                    </>
                )}
            </div>

            <div className="border-t border-zinc-800 px-6 py-4">
                <Button
                    onClick={onApply}
                    className="w-full bg-violet-600 text-white hover:bg-violet-700"
                >
                    Appliquer ce template
                </Button>
            </div>
        </div>
    )
}

function DetailSection({
    title,
    items,
}: {
    title: string
    items: string[]
}) {
    return (
        <div>
            <h3 className="mb-2 text-sm font-medium text-zinc-300">
                {title}
            </h3>
            <div className="flex flex-wrap gap-1.5">
                {items.map((item) => (
                    <span
                        key={item}
                        className={cn(
                            "rounded-md bg-zinc-800 px-2 py-1 text-xs text-zinc-300",
                        )}
                    >
                        {item}
                    </span>
                ))}
            </div>
        </div>
    )
}
