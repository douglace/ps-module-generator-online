import { useEffect, useRef, useState } from "react"
import { FolderTree } from "lucide-react"
import type { ModuleFormValues } from "@/components/generator/schema"

interface ModuleCompletenessProps {
    fileCount: number
    folderCount: number
    formValues: ModuleFormValues
}

function calculateCompleteness(formValues: ModuleFormValues): number {
    let score = 0
    const { moduleName, authorName, displayName, description } = formValues

    // Module info: 10%
    if (moduleName && authorName && displayName && description) score += 10

    // Entities: 25%
    const hasEntitiesWithFields = formValues.entities.some(
        (e) => e.name && e.fields.length > 0,
    )
    if (hasEntitiesWithFields) score += 25

    // Admin controllers: 25%
    if (formValues.adminControllers.some((c) => c.name)) score += 25

    // Hooks: 15%
    if (formValues.hooks.some((h) => h.name)) score += 15

    // Tables: 10%
    if (formValues.tables.some((t) => t.name)) score += 10

    // Features: 15%
    const hasFeaturesWithFields = formValues.features.some(
        (f) => f.name && f.fields.length > 0,
    )
    if (hasFeaturesWithFields) score += 15

    return score
}

function useAnimatedCount(target: number, duration = 300): number {
    const [current, setCurrent] = useState(target)
    const previousRef = useRef(target)

    useEffect(() => {
        const from = previousRef.current
        const to = target
        previousRef.current = target

        if (from === to) return

        const startTime = performance.now()

        let rafId: number

        function animate(now: number) {
            const elapsed = now - startTime
            const progress = Math.min(elapsed / duration, 1)

            setCurrent(Math.round(from + (to - from) * progress))

            if (progress < 1) {
                rafId = requestAnimationFrame(animate)
            }
        }

        rafId = requestAnimationFrame(animate)

        return () => cancelAnimationFrame(rafId)
    }, [target, duration])

    return current
}

export function ModuleCompleteness({
    fileCount,
    folderCount,
    formValues,
}: ModuleCompletenessProps) {
    const completeness = calculateCompleteness(formValues)
    const animatedFileCount = useAnimatedCount(fileCount)

    return (
        <div className="space-y-2">
            <div className="flex items-center gap-2">
                <FolderTree className="h-4 w-4 text-violet-400" />
                <h3 className="text-sm font-medium text-zinc-200">
                    Structure du module
                </h3>
            </div>

            <p className="text-sm text-zinc-400">
                {animatedFileCount} fichier{animatedFileCount !== 1 ? "s" : ""} &middot;{" "}
                {folderCount} dossier{folderCount !== 1 ? "s" : ""}
            </p>

            <div className="flex items-center gap-2">
                <div className="h-1.5 flex-1 rounded-full bg-zinc-800">
                    <div
                        className="h-full rounded-full bg-violet-500 transition-all duration-500"
                        style={{ width: `${completeness}%` }}
                    />
                </div>
                <span className="text-xs text-zinc-500">{completeness}%</span>
            </div>
        </div>
    )
}
