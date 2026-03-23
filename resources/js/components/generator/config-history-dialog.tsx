import { useState } from "react"
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { ScrollArea } from "@/components/ui/scroll-area"
import { useModuleConfigStore } from "@/store/module-config-store"
import { Clock, GitFork, RotateCcw, Trash2, Copy } from "lucide-react"
import { toast } from "sonner"
import type { ModuleFormValues } from "@/components/generator/schema"

interface ConfigHistoryDialogProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    onLoadConfig: (config: ModuleFormValues) => void
}

function formatDate(iso: string): string {
    const d = new Date(iso)
    return d.toLocaleDateString("fr-FR", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    })
}

function formatRelative(iso: string): string {
    const diff = Date.now() - new Date(iso).getTime()
    const minutes = Math.floor(diff / 60000)
    if (minutes < 1) return "à l'instant"
    if (minutes < 60) return `il y a ${minutes}min`
    const hours = Math.floor(minutes / 60)
    if (hours < 24) return `il y a ${hours}h`
    const days = Math.floor(hours / 24)
    return `il y a ${days}j`
}

export function ConfigHistoryDialog({ open, onOpenChange, onLoadConfig }: ConfigHistoryDialogProps) {
    const { configs, removeConfig, forkConfig, restoreVersion, getConfig } = useModuleConfigStore()
    const [forkingModule, setForkingModule] = useState<string | null>(null)
    const [forkName, setForkName] = useState("")
    const [expandedModule, setExpandedModule] = useState<string | null>(null)

    const entries = Object.entries(configs).sort(
        ([, a], [, b]) => new Date(b.updatedAt).getTime() - new Date(a.updatedAt).getTime()
    )

    const handleFork = (sourceName: string) => {
        if (!forkName.trim()) {
            toast.error("Entrez un nom pour le fork")
            return
        }
        if (forkConfig(sourceName, forkName.trim())) {
            toast.success(`Config "${forkName}" créée depuis "${sourceName}"`)
            setForkingModule(null)
            setForkName("")
        } else {
            toast.error("Ce nom existe déjà")
        }
    }

    const handleRestore = (moduleName: string, versionIndex: number) => {
        if (restoreVersion(moduleName, versionIndex)) {
            const restored = getConfig(moduleName)
            if (restored) {
                onLoadConfig(restored)
                toast.success("Version restaurée et chargée")
            }
        }
    }

    const handleLoad = (moduleName: string) => {
        const config = getConfig(moduleName)
        if (config) {
            onLoadConfig(config)
            onOpenChange(false)
        }
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-2xl max-h-[80vh] bg-zinc-950 border-zinc-800 p-0 gap-0">
                <DialogHeader className="px-6 py-4 border-b border-zinc-800">
                    <DialogTitle className="text-zinc-200">
                        Configurations sauvegardées ({entries.length})
                    </DialogTitle>
                </DialogHeader>

                <ScrollArea className="max-h-[60vh]">
                    {entries.length === 0 ? (
                        <div className="p-8 text-center text-zinc-500 text-sm">
                            Aucune configuration sauvegardée
                        </div>
                    ) : (
                        <div className="divide-y divide-zinc-800">
                            {entries.map(([name, entry]) => (
                                <div key={name} className="px-6 py-4">
                                    <div className="flex items-start justify-between">
                                        <div className="flex-1">
                                            <button
                                                type="button"
                                                onClick={() => handleLoad(name)}
                                                className="font-mono text-sm font-medium text-violet-400 hover:text-violet-300"
                                            >
                                                {name}
                                            </button>
                                            <div className="flex items-center gap-3 mt-1 text-xs text-zinc-500">
                                                <span>{entry.current.displayName}</span>
                                                <span>PS{entry.current.prestashopVersion}</span>
                                                <span>{entry.current.entities?.length ?? 0} entités</span>
                                                <span title={formatDate(entry.updatedAt)}>
                                                    <Clock className="inline h-3 w-3 mr-0.5" />
                                                    {formatRelative(entry.updatedAt)}
                                                </span>
                                                {entry.versions.length > 1 && (
                                                    <span className="text-zinc-600">
                                                        {entry.versions.length} versions
                                                    </span>
                                                )}
                                            </div>
                                        </div>

                                        <div className="flex items-center gap-1 shrink-0">
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon"
                                                className="h-7 w-7 text-zinc-500 hover:text-zinc-300"
                                                onClick={() => handleLoad(name)}
                                                title="Charger"
                                            >
                                                <Copy className="h-3.5 w-3.5" />
                                            </Button>

                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon"
                                                className="h-7 w-7 text-zinc-500 hover:text-zinc-300"
                                                onClick={() => {
                                                    setForkingModule(forkingModule === name ? null : name)
                                                    setForkName(name + "_fork")
                                                }}
                                                title="Fork"
                                            >
                                                <GitFork className="h-3.5 w-3.5" />
                                            </Button>

                                            {entry.versions.length > 1 && (
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="icon"
                                                    className="h-7 w-7 text-zinc-500 hover:text-zinc-300"
                                                    onClick={() => setExpandedModule(expandedModule === name ? null : name)}
                                                    title="Historique"
                                                >
                                                    <RotateCcw className="h-3.5 w-3.5" />
                                                </Button>
                                            )}

                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon"
                                                className="h-7 w-7 text-zinc-500 hover:text-red-400"
                                                onClick={() => {
                                                    removeConfig(name)
                                                    toast.success(`"${name}" supprimé`)
                                                }}
                                                title="Supprimer"
                                            >
                                                <Trash2 className="h-3.5 w-3.5" />
                                            </Button>
                                        </div>
                                    </div>

                                    {/* Fork input */}
                                    {forkingModule === name && (
                                        <div className="mt-3 flex items-center gap-2">
                                            <Input
                                                value={forkName}
                                                onChange={(e) => setForkName(e.target.value)}
                                                placeholder="Nom du fork"
                                                className="h-8 text-xs bg-zinc-900 border-zinc-700"
                                            />
                                            <Button
                                                type="button"
                                                size="sm"
                                                className="h-8 text-xs"
                                                onClick={() => handleFork(name)}
                                            >
                                                Fork
                                            </Button>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                className="h-8 text-xs"
                                                onClick={() => setForkingModule(null)}
                                            >
                                                Annuler
                                            </Button>
                                        </div>
                                    )}

                                    {/* Version history */}
                                    {expandedModule === name && entry.versions.length > 1 && (
                                        <div className="mt-3 space-y-1 pl-4 border-l-2 border-zinc-800">
                                            {entry.versions.map((version, i) => (
                                                <div key={i} className="flex items-center justify-between text-xs py-1">
                                                    <div className="text-zinc-500">
                                                        <span className="text-zinc-600 font-mono">v{entry.versions.length - i}</span>
                                                        <span className="mx-2">{formatDate(version.savedAt)}</span>
                                                        {version.label && <span className="text-zinc-600">— {version.label}</span>}
                                                    </div>
                                                    {i > 0 && (
                                                        <Button
                                                            type="button"
                                                            variant="ghost"
                                                            size="sm"
                                                            className="h-6 text-[10px] text-zinc-500 hover:text-violet-400"
                                                            onClick={() => handleRestore(name, i)}
                                                        >
                                                            Restaurer
                                                        </Button>
                                                    )}
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    )}
                </ScrollArea>
            </DialogContent>
        </Dialog>
    )
}
