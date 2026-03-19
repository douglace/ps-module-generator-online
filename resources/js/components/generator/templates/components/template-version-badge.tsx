import { cn } from "@/lib/utils"
import type { TemplateVersion } from "../types"

const versionStyles: Record<TemplateVersion, string> = {
    "8": "bg-blue-500/15 text-blue-400",
    "9": "bg-emerald-500/15 text-emerald-400",
    both: "bg-zinc-700/50 text-zinc-400",
}

const versionLabels: Record<TemplateVersion, string> = {
    "8": "V8",
    "9": "V9",
    both: "V8/V9",
}

interface TemplateVersionBadgeProps {
    version: TemplateVersion
    className?: string
}

export function TemplateVersionBadge({
    version,
    className,
}: TemplateVersionBadgeProps) {
    return (
        <span
            className={cn(
                "inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-medium",
                versionStyles[version],
                className,
            )}
        >
            {versionLabels[version]}
        </span>
    )
}
