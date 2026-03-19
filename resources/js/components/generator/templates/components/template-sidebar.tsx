import { cn } from "@/lib/utils"
import type { CategoryInfo } from "../registry"
import type { TemplateCategory } from "../types"

interface TemplateSidebarProps {
    categories: CategoryInfo[]
    activeCategory: TemplateCategory | "all"
    onCategoryChange: (category: TemplateCategory | "all") => void
}

export function TemplateSidebar({
    categories,
    activeCategory,
    onCategoryChange,
}: TemplateSidebarProps) {
    return (
        <nav className="flex w-40 shrink-0 flex-col gap-0.5 border-r border-zinc-800 py-2 pr-2">
            {categories.map((cat) => (
                <button
                    key={cat.id}
                    type="button"
                    onClick={() => onCategoryChange(cat.id)}
                    className={cn(
                        "flex items-center justify-between rounded-r-md border-l-2 px-3 py-1.5 text-left text-sm transition-colors",
                        activeCategory === cat.id
                            ? "border-violet-500 bg-zinc-800 font-medium text-white"
                            : "border-transparent text-zinc-400 hover:bg-zinc-800/50 hover:text-zinc-300",
                    )}
                >
                    <span>{cat.label}</span>
                    <span
                        className={cn(
                            "text-xs tabular-nums",
                            activeCategory === cat.id
                                ? "text-violet-400"
                                : "text-zinc-600",
                        )}
                    >
                        {cat.count}
                    </span>
                </button>
            ))}
        </nav>
    )
}
