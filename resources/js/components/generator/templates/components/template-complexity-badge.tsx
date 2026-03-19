import { cn } from "@/lib/utils"
import type { TemplateComplexity } from "../types"

const complexityStyles: Record<TemplateComplexity, string> = {
    simple: "bg-green-500/15 text-green-400",
    moderate: "bg-amber-500/15 text-amber-400",
    complex: "bg-red-500/15 text-red-400",
}

const complexityLabels: Record<TemplateComplexity, string> = {
    simple: "Simple",
    moderate: "Modéré",
    complex: "Complexe",
}

interface TemplateComplexityBadgeProps {
    complexity: TemplateComplexity
    className?: string
}

export function TemplateComplexityBadge({
    complexity,
    className,
}: TemplateComplexityBadgeProps) {
    return (
        <span
            className={cn(
                "inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-medium",
                complexityStyles[complexity],
                className,
            )}
        >
            {complexityLabels[complexity]}
        </span>
    )
}
