import { useState, useCallback, useEffect } from "react"
import { X } from "lucide-react"

import { Button } from "@/components/ui/button"
import { ScrollArea } from "@/components/ui/scroll-area"
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
} from "@/components/ui/sheet"
import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template, TemplateCategory, TemplateComplexity, TemplateVersion } from "../types"
import { filterTemplates, getCategories } from "../registry"
import { TemplateSidebar } from "./template-sidebar"
import { TemplateGrid } from "./template-grid"
import { TemplateDetail } from "./template-detail"
import { TemplateSearch } from "./template-search"
import { TemplateVersionBadge } from "./template-version-badge"
import { TemplateComplexityBadge } from "./template-complexity-badge"

interface TemplateBrowserProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    onSelect: (template: ModuleFormValues) => void
}

export function TemplateBrowser({
    open,
    onOpenChange,
    onSelect,
}: TemplateBrowserProps) {
    const [search, setSearch] = useState("")
    const [category, setCategory] = useState<TemplateCategory | "all">("all")
    const [versionFilter, setVersionFilter] = useState<
        TemplateVersion | undefined
    >(undefined)
    const [complexityFilter, setComplexityFilter] = useState<
        TemplateComplexity | undefined
    >(undefined)
    const [selectedTemplate, setSelectedTemplate] =
        useState<Template | null>(null)

    const filtered = filterTemplates({
        search,
        category,
        version: versionFilter,
        complexity: complexityFilter,
    })

    const categories = getCategories(filtered)

    const handleApply = useCallback(() => {
        if (!selectedTemplate) return
        onSelect(selectedTemplate.build())
        onOpenChange(false)
    }, [selectedTemplate, onSelect, onOpenChange])

    const handleBack = useCallback(() => {
        setSelectedTemplate(null)
    }, [])

    // Reset state when closing
    useEffect(() => {
        if (!open) {
            setSelectedTemplate(null)
            setSearch("")
            setCategory("all")
            setVersionFilter(undefined)
            setComplexityFilter(undefined)
        }
    }, [open])

    // Escape: back to grid first, then close sheet
    useEffect(() => {
        if (!open) return

        function handleKeyDown(e: KeyboardEvent) {
            if (e.key === "Escape" && selectedTemplate) {
                e.preventDefault()
                e.stopPropagation()
                setSelectedTemplate(null)
            }
            if (e.key === "Enter" && selectedTemplate) {
                e.preventDefault()
                handleApply()
            }
        }

        document.addEventListener("keydown", handleKeyDown, true)
        return () =>
            document.removeEventListener("keydown", handleKeyDown, true)
    }, [open, selectedTemplate, handleApply])

    function toggleVersion(v: TemplateVersion) {
        setVersionFilter((prev) => (prev === v ? undefined : v))
    }

    function toggleComplexity(c: TemplateComplexity) {
        setComplexityFilter((prev) => (prev === c ? undefined : c))
    }

    return (
        <Sheet open={open} onOpenChange={onOpenChange}>
            <SheetContent
                side="right"
                className="flex w-[90vw] max-w-5xl flex-col gap-0 overflow-hidden border-zinc-800 bg-zinc-950 p-0 sm:max-w-5xl [&>button.absolute]:hidden"
            >
                <SheetHeader className="flex-row items-center justify-between border-b border-zinc-800 px-6 py-4">
                    <SheetTitle className="text-white">
                        Templates
                    </SheetTitle>
                    <div className="flex items-center gap-3">
                        <div className="w-64">
                            <TemplateSearch
                                value={search}
                                onChange={setSearch}
                            />
                        </div>
                        <Button
                            variant="ghost"
                            size="icon"
                            onClick={() => onOpenChange(false)}
                            className="h-8 w-8 text-zinc-400 hover:text-white"
                        >
                            <X className="h-4 w-4" />
                        </Button>
                    </div>
                </SheetHeader>

                {selectedTemplate ? (
                    <div className="flex min-h-0 flex-1 flex-col">
                        <TemplateDetail
                            template={selectedTemplate}
                            onBack={handleBack}
                            onApply={handleApply}
                        />
                    </div>
                ) : (
                    <div className="flex flex-1 overflow-hidden">
                        <TemplateSidebar
                            categories={categories}
                            activeCategory={category}
                            onCategoryChange={setCategory}
                        />

                        <div className="flex flex-1 flex-col overflow-hidden">
                            {/* Filter bar */}
                            <div className="flex flex-wrap items-center gap-2 border-b border-zinc-800 px-4 py-2.5">
                                <span className="text-xs text-zinc-500">
                                    Version:
                                </span>
                                <FilterToggle
                                    active={versionFilter === "8"}
                                    onClick={() => toggleVersion("8")}
                                >
                                    <TemplateVersionBadge version="8" />
                                </FilterToggle>
                                <FilterToggle
                                    active={versionFilter === "9"}
                                    onClick={() => toggleVersion("9")}
                                >
                                    <TemplateVersionBadge version="9" />
                                </FilterToggle>

                                <span className="ml-2 text-xs text-zinc-500">
                                    Complexité:
                                </span>
                                <FilterToggle
                                    active={
                                        complexityFilter === "simple"
                                    }
                                    onClick={() =>
                                        toggleComplexity("simple")
                                    }
                                >
                                    <TemplateComplexityBadge complexity="simple" />
                                </FilterToggle>
                                <FilterToggle
                                    active={
                                        complexityFilter === "moderate"
                                    }
                                    onClick={() =>
                                        toggleComplexity("moderate")
                                    }
                                >
                                    <TemplateComplexityBadge complexity="moderate" />
                                </FilterToggle>
                                <FilterToggle
                                    active={
                                        complexityFilter === "complex"
                                    }
                                    onClick={() =>
                                        toggleComplexity("complex")
                                    }
                                >
                                    <TemplateComplexityBadge complexity="complex" />
                                </FilterToggle>
                            </div>

                            <ScrollArea className="flex-1">
                                <div className="p-4">
                                    <TemplateGrid
                                        templates={filtered}
                                        onSelect={setSelectedTemplate}
                                    />
                                </div>
                            </ScrollArea>
                        </div>
                    </div>
                )}
            </SheetContent>
        </Sheet>
    )
}

function FilterToggle({
    active,
    onClick,
    children,
}: {
    active: boolean
    onClick: () => void
    children: React.ReactNode
}) {
    return (
        <button
            type="button"
            onClick={onClick}
            className={`rounded-md transition-opacity ${active ? "opacity-100 ring-1 ring-violet-500" : "opacity-60 hover:opacity-80"}`}
        >
            {children}
        </button>
    )
}
