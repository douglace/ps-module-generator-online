import { type UseFormReturn } from "react-hook-form"
import { Box, Download, Eye, Loader2, PanelRightClose, PanelRightOpen, Save, Upload, Zap } from "lucide-react"

import { Button } from "@/components/ui/button"
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from "@/components/ui/tooltip"
import type { ModuleFormValues } from "@/components/generator/schema"

interface GeneratorHeaderProps {
    form: UseFormReturn<ModuleFormValues>
    onSave: () => void
    onGenerate: () => void
    onPreview?: () => void
    onExport: () => void
    onImport: () => void
    loading: boolean
    previewLoading?: boolean
    onTogglePreview?: () => void
    previewOpen?: boolean
}

export function GeneratorHeader({
    form,
    onSave,
    onGenerate,
    onPreview,
    onExport,
    onImport,
    loading,
    previewLoading,
    onTogglePreview,
    previewOpen,
}: GeneratorHeaderProps) {
    const moduleName = form.watch("moduleName")

    return (
        <header className="h-14 shrink-0 border-b border-zinc-800 bg-zinc-950 px-4 flex items-center">
            {/* Left: Logo + title */}
            <div className="flex items-center gap-2.5">
                <div className="flex items-center justify-center h-7 w-7 rounded bg-violet-600">
                    <Box className="h-4 w-4 text-white" />
                </div>
                <span className="text-sm font-semibold text-zinc-100">
                    Module Generator
                </span>
            </div>

            {/* Center: Module name */}
            <div className="flex-1 flex items-center justify-center">
                <span className="font-mono text-sm text-zinc-400">
                    {moduleName || "nouveau module"}
                </span>
            </div>

            {/* Right: Actions */}
            <div className="flex items-center gap-2">
                {onTogglePreview && (
                    <Tooltip>
                        <TooltipTrigger asChild>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={onTogglePreview}
                                className="hidden lg:inline-flex text-zinc-400 hover:text-zinc-200"
                            >
                                {previewOpen ? (
                                    <PanelRightClose className="h-4 w-4" />
                                ) : (
                                    <PanelRightOpen className="h-4 w-4" />
                                )}
                            </Button>
                        </TooltipTrigger>
                        <TooltipContent>Structure du module</TooltipContent>
                    </Tooltip>
                )}

                <Tooltip>
                    <TooltipTrigger asChild>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            onClick={onImport}
                            className="text-zinc-400 hover:text-zinc-200"
                        >
                            <Upload className="h-4 w-4" />
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent side="bottom">Importer config</TooltipContent>
                </Tooltip>

                <Tooltip>
                    <TooltipTrigger asChild>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            onClick={onExport}
                            className="text-zinc-400 hover:text-zinc-200"
                        >
                            <Download className="h-4 w-4" />
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent side="bottom">Exporter config</TooltipContent>
                </Tooltip>

                <Tooltip>
                    <TooltipTrigger asChild>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            onClick={onSave}
                            className="border-zinc-700 bg-zinc-900 text-zinc-300 hover:bg-zinc-800 hover:text-zinc-100"
                        >
                            <Save className="h-4 w-4" />
                            <span>Sauvegarder</span>
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent side="bottom">
                        <span>Sauvegarder</span>
                        <kbd className="ml-2 bg-zinc-700 px-1.5 py-0.5 rounded text-[10px] font-mono">
                            &#x2318;S
                        </kbd>
                    </TooltipContent>
                </Tooltip>

                {onPreview && (
                    <Tooltip>
                        <TooltipTrigger asChild>
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                onClick={onPreview}
                                disabled={previewLoading}
                                className="border-zinc-700 bg-zinc-900 text-zinc-300 hover:bg-zinc-800 hover:text-zinc-100"
                            >
                                {previewLoading ? (
                                    <Loader2 className="h-4 w-4 animate-spin" />
                                ) : (
                                    <Eye className="h-4 w-4" />
                                )}
                                <span>Preview</span>
                            </Button>
                        </TooltipTrigger>
                        <TooltipContent side="bottom">Prévisualiser le code généré</TooltipContent>
                    </Tooltip>
                )}

                <Tooltip>
                    <TooltipTrigger asChild>
                        <Button
                            type="button"
                            size="sm"
                            onClick={onGenerate}
                            disabled={loading}
                            className="bg-violet-600 text-white hover:bg-violet-500 disabled:opacity-50"
                        >
                            {loading ? (
                                <Loader2 className="h-4 w-4 animate-spin" />
                            ) : (
                                <Zap className="h-4 w-4" />
                            )}
                            <span>Générer</span>
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent side="bottom">
                        <span>Générer le module</span>
                        <kbd className="ml-2 bg-zinc-700 px-1.5 py-0.5 rounded text-[10px] font-mono">
                            &#x2318;&#x21A9;
                        </kbd>
                    </TooltipContent>
                </Tooltip>
            </div>
        </header>
    )
}
