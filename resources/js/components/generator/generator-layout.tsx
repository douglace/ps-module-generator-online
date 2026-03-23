import { useState, useCallback } from "react"
import { PreviewPanel } from "@/components/generator/preview/preview-panel"
import { type UseFormReturn } from "react-hook-form"
import { v4 as uuidv4 } from "uuid"
import axios from "axios"
import { toast } from "sonner"

import { Form } from "@/components/ui/form"
import { TooltipProvider } from "@/components/ui/tooltip"
import type { ModuleFormValues } from "@/components/generator/schema"
import { GeneratorHeader } from "@/components/generator/generator-header"
import { GeneratorSidebar } from "@/components/generator/generator-sidebar"
import { ModulePanel } from "@/components/generator/panels/module-panel"
import { EntitiesPanel } from "@/components/generator/panels/entities-panel"
import { ControllersPanel } from "@/components/generator/panels/controllers-panel"
import { TablesPanel } from "@/components/generator/panels/tables-panel"
import { HooksPanel } from "@/components/generator/panels/hooks-panel"
import { FeaturesPanel } from "@/components/generator/panels/features-panel"
import { CommandPalette } from "@/components/generator/command-palette"
import { TemplateBrowser } from "@/components/generator/templates/components/template-browser"
import { SummaryPanel } from "@/components/generator/summary-panel"
import { ImportConfigDialog } from "@/components/generator/import-config-dialog"
import { useKeyboardShortcuts } from "@/components/generator/hooks/use-keyboard-shortcuts"
import { useModuleConfigStore } from "@/store/module-config-store"
import { FullPreviewDialog } from "@/components/generator/preview/full-preview-dialog"
import { ConfigHistoryDialog } from "@/components/generator/config-history-dialog"

export type Section =
    | "module"
    | "entities"
    | "controllers"
    | "tables"
    | "hooks"
    | "features"

interface GeneratorLayoutProps {
    form: UseFormReturn<ModuleFormValues>
}

export function GeneratorLayout({ form }: GeneratorLayoutProps) {
    const [activeSection, setActiveSection] = useState<Section>("module")
    const [commandPaletteOpen, setCommandPaletteOpen] = useState(false)
    const [templatePickerOpen, setTemplatePickerOpen] = useState(false)
    const [summaryOpen, setSummaryOpen] = useState(false)
    const [importDialogOpen, setImportDialogOpen] = useState(false)
    const [historyOpen, setHistoryOpen] = useState(false)
    const [loading, setLoading] = useState(false)
    const [fullPreviewOpen, setFullPreviewOpen] = useState(false)
    const [fullPreviewData, setFullPreviewData] = useState<{ moduleName: string; fileCount: number; files: Array<{ path: string; content: string | null; size: number; extension: string }> } | null>(null)
    const [previewLoading, setPreviewLoading] = useState(false)
    const [previewOpen, setPreviewOpen] = useState(() => {
        if (typeof window === "undefined") return true
        return localStorage.getItem("ps-generator-preview-open") !== "false"
    })

    const togglePreview = useCallback(() => {
        setPreviewOpen((prev) => {
            const next = !prev
            localStorage.setItem("ps-generator-preview-open", String(next))
            return next
        })
    }, [])

    const { addConfig, updateConfig, configExists, getAllConfigs } =
        useModuleConfigStore()

    const allFormValues = form.watch()
    const prestashopVersion = allFormValues.prestashopVersion
    const entities = allFormValues.entities
    const adminControllers = allFormValues.adminControllers
    const frontControllers = allFormValues.frontControllers
    const tables = allFormValues.tables
    const hooks = allFormValues.hooks
    const features = allFormValues.features

    const handleSave = useCallback(() => {
        const data = form.getValues()
        if (!data.moduleName || !data.authorName) {
            toast.error("Informations incomplètes", {
                description:
                    "Veuillez remplir au moins le nom du module et le nom de l'auteur.",
            })
            return
        }

        const exists = configExists(data.moduleName)
        let success = false

        if (exists) {
            success = updateConfig(data.moduleName, data)
            if (success) {
                toast.success("Configuration mise à jour")
            } else {
                toast.error("Impossible de mettre à jour la configuration.")
            }
        } else {
            success = addConfig(data)
            if (success) {
                toast.success("Configuration enregistrée")
            } else {
                toast.error("Impossible d'enregistrer la configuration.")
            }
        }
    }, [form, addConfig, updateConfig, configExists])

    const handleGenerate = useCallback(async () => {
        const isValid = await form.trigger()
        if (!isValid) {
            toast.error("Formulaire invalide", {
                description: "Veuillez corriger les erreurs avant de générer.",
            })
            return
        }

        setLoading(true)
        const data = form.getValues()

        try {
            addConfig(data)

            const apiUrl =
                (window as any).__PS_GENERATOR_API_URL__ ||
                "/prestashop-generator/generate"
            const response = await axios.post(apiUrl, data, {
                responseType: "blob",
            })

            const url = window.URL.createObjectURL(new Blob([response.data]))
            const link = document.createElement("a")
            link.href = url

            const contentDisposition = response.headers["content-disposition"]
            let fileName = `${data.moduleName}.zip`
            if (contentDisposition) {
                const match = contentDisposition.match(/filename="(.+)"/)
                if (match?.[1]) fileName = match[1]
            }

            link.setAttribute("download", fileName)
            document.body.appendChild(link)
            link.click()
            link.remove()
            window.URL.revokeObjectURL(url)

            toast.success("Module généré avec succès !")
        } catch (error) {
            console.error("Erreur lors du téléchargement:", error)
            toast.error(
                "Une erreur est survenue lors de la génération du module",
            )
        } finally {
            setLoading(false)
        }
    }, [form, addConfig])

    const handlePreview = useCallback(async () => {
        const isValid = await form.trigger()
        if (!isValid) {
            toast.error("Formulaire invalide", {
                description: "Veuillez corriger les erreurs avant de prévisualiser.",
            })
            return
        }

        setPreviewLoading(true)
        const data = form.getValues()

        try {
            const apiUrl =
                (window as any).__PS_GENERATOR_API_URL__?.replace('/generate', '/preview') ||
                "/prestashop-generator/preview"
            const response = await axios.post(apiUrl, data)
            setFullPreviewData(response.data)
            setFullPreviewOpen(true)
        } catch (error) {
            console.error("Erreur lors de la prévisualisation:", error)
            toast.error("Erreur lors de la prévisualisation du module")
        } finally {
            setPreviewLoading(false)
        }
    }, [form])

    const handleExport = useCallback(() => {
        const data = form.getValues()
        const json = JSON.stringify(data, null, 2)
        const blob = new Blob([json], { type: "application/json" })
        const url = URL.createObjectURL(blob)
        const link = document.createElement("a")
        link.href = url
        link.download = `${data.moduleName || "module"}-config.json`
        document.body.appendChild(link)
        link.click()
        link.remove()
        URL.revokeObjectURL(url)
        toast.success("Configuration exportée")
    }, [form])

    const handleImport = useCallback(() => {
        setImportDialogOpen(true)
    }, [])

    const handleCommandAction = useCallback(
        (action: string) => {
            switch (action) {
                case "generate":
                    handleGenerate()
                    break
                case "preview":
                    handlePreview()
                    break
                case "save":
                    handleSave()
                    break
                case "export":
                    handleExport()
                    break
                case "import":
                    handleImport()
                    break
                case "templates":
                    setTemplatePickerOpen(true)
                    break
                case "add-entity":
                    setActiveSection("entities")
                    form.setValue("entities", [
                        ...form.getValues("entities"),
                        {
                            id: uuidv4(),
                            name: "",
                            isMultilang: false,
                            isMultistore: false,
                            hasMainImage: false,
                            hasSortPosition: false,
                            exposeApi: false,
                            apiGet: true,
                            apiCreate: true,
                            apiUpdate: true,
                            apiDelete: true,
                            fields: [],
                        },
                    ])
                    break
                case "add-admin-controller":
                    setActiveSection("controllers")
                    form.setValue("adminControllers", [
                        ...form.getValues("adminControllers"),
                        {
                            id: uuidv4(),
                            name: "",
                            linkedToEntity: false,
                            isConfigController: false,
                            configFields: [],
                        },
                    ])
                    break
                case "add-front-controller":
                    setActiveSection("controllers")
                    form.setValue("frontControllers", [
                        ...form.getValues("frontControllers"),
                        {
                            id: uuidv4(),
                            name: "",
                            linkedToEntity: false,
                        },
                    ])
                    break
                case "add-table":
                    setActiveSection("tables")
                    form.setValue("tables", [
                        ...form.getValues("tables"),
                        { id: uuidv4(), name: "", fields: [] },
                    ])
                    break
                case "add-hook":
                    setActiveSection("hooks")
                    form.setValue("hooks", [
                        ...form.getValues("hooks"),
                        {
                            id: uuidv4(),
                            name: "",
                            isCustom: false,
                            displayEntity: false,
                        },
                    ])
                    break
                case "add-feature":
                    setActiveSection("features")
                    form.setValue("features", [
                        ...form.getValues("features"),
                        {
                            id: uuidv4(),
                            name: "",
                            pageType: "product",
                            isMultistore: false,
                            fields: [],
                        },
                    ])
                    break
            }
        },
        [form, handleGenerate, handleSave, handleExport, handleImport],
    )

    const handleLoadConfig = useCallback(
        (config: ModuleFormValues) => {
            form.reset(config)
            toast("Configuration chargée", {
                description: `Module ${config.moduleName} chargé.`,
            })
        },
        [form],
    )

    const handleTemplateSelect = useCallback(
        (template: ModuleFormValues) => {
            form.reset(template)
            setTemplatePickerOpen(false)
            toast.success("Template appliqué", {
                description: `Template chargé pour ${template.moduleName}.`,
            })
        },
        [form],
    )

    useKeyboardShortcuts({
        onCommandPalette: () => setCommandPaletteOpen((v) => !v),
        onNavigate: setActiveSection,
        onSave: handleSave,
        onGenerate: handleGenerate,
        onAdd: () => {
            /* handled by individual panels */
        },
        onDelete: () => {
            /* handled by individual panels */
        },
    })

    function renderPanel() {
        switch (activeSection) {
            case "module":
                return <ModulePanel control={form.control} />
            case "entities":
                return (
                    <EntitiesPanel
                        control={form.control}
                        entities={entities}
                        setValue={form.setValue}
                        getValues={form.getValues}
                        prestashopVersion={prestashopVersion}
                    />
                )
            case "controllers":
                return (
                    <ControllersPanel
                        control={form.control}
                        entities={entities}
                        adminControllers={adminControllers}
                        frontControllers={frontControllers}
                        setValue={form.setValue}
                    />
                )
            case "tables":
                return (
                    <TablesPanel
                        control={form.control}
                        tables={tables}
                        setValue={form.setValue}
                    />
                )
            case "hooks":
                return (
                    <HooksPanel
                        control={form.control}
                        entities={entities}
                        hooks={hooks}
                        setValue={form.setValue}
                    />
                )
            case "features":
                return (
                    <FeaturesPanel
                        control={form.control}
                        features={features}
                        setValue={form.setValue}
                    />
                )
        }
    }

    return (
        <TooltipProvider>
            <div className="flex min-h-screen flex-col bg-zinc-950 text-zinc-100">
                <GeneratorHeader
                    form={form}
                    onSave={handleSave}
                    onGenerate={handleGenerate}
                    onPreview={handlePreview}
                    onExport={handleExport}
                    onImport={handleImport}
                    loading={loading}
                    previewLoading={previewLoading}
                    onTogglePreview={togglePreview}
                    previewOpen={previewOpen}
                />

                <div className="flex flex-1 overflow-hidden">
                    <GeneratorSidebar
                        activeSection={activeSection}
                        onSectionChange={setActiveSection}
                        form={form}
                        onOpenTemplates={() => setTemplatePickerOpen(true)}
                        onOpenSummary={() => setSummaryOpen(true)}
                        onOpenHistory={() => setHistoryOpen(true)}
                        onOpenCommandPalette={() =>
                            setCommandPaletteOpen(true)
                        }
                    />

                    <main className="flex-1 overflow-y-auto bg-zinc-900">
                        <Form {...form}>
                            <form
                                onSubmit={(e) => {
                                    e.preventDefault()
                                    handleGenerate()
                                }}
                                className="h-full"
                            >
                                {renderPanel()}
                            </form>
                        </Form>
                    </main>

                    <PreviewPanel
                        formValues={allFormValues}
                        prestashopVersion={prestashopVersion}
                        open={previewOpen}
                    />
                </div>

                <CommandPalette
                    open={commandPaletteOpen}
                    onOpenChange={setCommandPaletteOpen}
                    onNavigate={(section) => {
                        setActiveSection(section)
                        setCommandPaletteOpen(false)
                    }}
                    onAction={handleCommandAction}
                    savedConfigs={getAllConfigs()}
                    onLoadConfig={handleLoadConfig}
                />

                <TemplateBrowser
                    open={templatePickerOpen}
                    onOpenChange={setTemplatePickerOpen}
                    onSelect={handleTemplateSelect}
                />

                <SummaryPanel
                    open={summaryOpen}
                    onOpenChange={setSummaryOpen}
                    form={form}
                    onGenerate={handleGenerate}
                    onNavigate={(section) => {
                        setActiveSection(section)
                        setSummaryOpen(false)
                    }}
                    loading={loading}
                />

                <ImportConfigDialog
                    open={importDialogOpen}
                    onOpenChange={setImportDialogOpen}
                    form={form}
                />

                <FullPreviewDialog
                    open={fullPreviewOpen}
                    onOpenChange={setFullPreviewOpen}
                    data={fullPreviewData}
                />

                <ConfigHistoryDialog
                    open={historyOpen}
                    onOpenChange={setHistoryOpen}
                    onLoadConfig={handleLoadConfig}
                />
            </div>
        </TooltipProvider>
    )
}
