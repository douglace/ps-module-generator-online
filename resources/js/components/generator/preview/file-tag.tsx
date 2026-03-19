import { cn } from "@/lib/utils"
import type { FileTag } from "./types"

interface FileTagBadgeProps {
    tag: FileTag
}

const tagConfig: Record<FileTag, { className: string; label: string }> = {
    api: { className: "bg-blue-500/20 text-blue-400", label: "API" },
    cqrs: { className: "bg-violet-500/20 text-violet-400", label: "CQRS" },
    hook: { className: "bg-amber-500/20 text-amber-400", label: "Hook" },
    entity: { className: "bg-emerald-500/20 text-emerald-400", label: "Entity" },
    new: { className: "bg-green-500/20 text-green-400 animate-pulse", label: "NEW" },
}

export function FileTagBadge({ tag }: FileTagBadgeProps) {
    const config = tagConfig[tag]

    return (
        <span
            className={cn(
                "text-[10px] font-medium leading-none rounded-full px-1.5 py-0.5 inline-flex items-center",
                config.className,
            )}
        >
            {config.label}
        </span>
    )
}
