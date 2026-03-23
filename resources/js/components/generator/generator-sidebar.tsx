import { type UseFormReturn } from "react-hook-form"
import {
    Box,
    Database,
    Layout,
    Table2,
    Webhook,
    Puzzle,
    Sparkles,
    ListChecks,
    History,
} from "lucide-react"

import { cn } from "@/lib/utils"
import { Separator } from "@/components/ui/separator"
import type { ModuleFormValues } from "@/components/generator/schema"
import type { Section } from "@/components/generator/generator-layout"

interface GeneratorSidebarProps {
    activeSection: Section
    onSectionChange: (section: Section) => void
    form: UseFormReturn<ModuleFormValues>
    onOpenTemplates: () => void
    onOpenSummary: () => void
    onOpenHistory?: () => void
    onOpenCommandPalette: () => void
}

const sections: {
    id: Section
    label: string
    icon: React.ComponentType<{ className?: string }>
    countField?: keyof ModuleFormValues
}[] = [
    { id: "module", label: "Module", icon: Box },
    { id: "entities", label: "Entités", icon: Database, countField: "entities" },
    {
        id: "controllers",
        label: "Controllers",
        icon: Layout,
    },
    { id: "tables", label: "Tables", icon: Table2, countField: "tables" },
    { id: "hooks", label: "Hooks", icon: Webhook, countField: "hooks" },
    { id: "features", label: "Features", icon: Puzzle, countField: "features" },
]

export function GeneratorSidebar({
    activeSection,
    onSectionChange,
    form,
    onOpenTemplates,
    onOpenSummary,
    onOpenHistory,
    onOpenCommandPalette,
}: GeneratorSidebarProps) {
    const entities = form.watch("entities")
    const adminControllers = form.watch("adminControllers")
    const frontControllers = form.watch("frontControllers")
    const tables = form.watch("tables")
    const hooks = form.watch("hooks")
    const features = form.watch("features")

    function getCount(section: (typeof sections)[number]): number | null {
        if (section.id === "controllers") {
            const total =
                (adminControllers?.length ?? 0) +
                (frontControllers?.length ?? 0)
            return total > 0 ? total : null
        }

        if (!section.countField) return null

        const values: Record<string, unknown[] | undefined> = {
            entities,
            tables,
            hooks,
            features,
        }

        const arr = values[section.countField]
        if (!arr || arr.length === 0) return null
        return arr.length
    }

    return (
        <aside className="w-56 shrink-0 border-r border-zinc-800 bg-zinc-950 flex flex-col">
            <nav className="flex-1 px-2 py-3 space-y-0.5">
                {sections.map((section) => {
                    const Icon = section.icon
                    const isActive = activeSection === section.id
                    const count = getCount(section)

                    return (
                        <button
                            key={section.id}
                            type="button"
                            onClick={() => onSectionChange(section.id)}
                            className={cn(
                                "w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm cursor-pointer transition-colors",
                                "hover:bg-zinc-800/50",
                                isActive
                                    ? "bg-zinc-800 text-white border-l-2 border-violet-500"
                                    : "text-zinc-400 border-l-2 border-transparent",
                            )}
                        >
                            <Icon className="h-4 w-4 shrink-0" />
                            <span>{section.label}</span>
                            {count !== null && (
                                <span className="ml-auto text-xs text-zinc-500 bg-zinc-800 px-1.5 py-0.5 rounded">
                                    {count}
                                </span>
                            )}
                        </button>
                    )
                })}

                <Separator className="my-3 bg-zinc-800" />

                <button
                    type="button"
                    onClick={onOpenTemplates}
                    className="w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm cursor-pointer transition-colors text-zinc-400 hover:bg-zinc-800/50"
                >
                    <Sparkles className="h-4 w-4 shrink-0" />
                    <span>Templates</span>
                </button>

                <button
                    type="button"
                    onClick={onOpenSummary}
                    className="w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm cursor-pointer transition-colors text-zinc-400 hover:bg-zinc-800/50"
                >
                    <ListChecks className="h-4 w-4 shrink-0" />
                    <span>Résumé</span>
                </button>

                {onOpenHistory && (
                    <button
                        type="button"
                        onClick={onOpenHistory}
                        className="w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm cursor-pointer transition-colors text-zinc-400 hover:bg-zinc-800/50"
                    >
                        <History className="h-4 w-4 shrink-0" />
                        <span>Historique</span>
                    </button>
                )}
            </nav>

            <div className="px-4 py-3 border-t border-zinc-800">
                <button
                    type="button"
                    onClick={onOpenCommandPalette}
                    className="w-full flex items-center justify-center gap-1.5 text-xs text-zinc-500 hover:text-zinc-400 transition-colors cursor-pointer"
                >
                    <kbd className="bg-zinc-800 px-1.5 py-0.5 rounded text-[10px] font-mono">
                        &#x2318;K
                    </kbd>
                    <span>Palette de commandes</span>
                </button>
            </div>
        </aside>
    )
}
