import { ExternalLink, Trash2 } from "lucide-react"
import { Badge } from "@/components/ui/badge"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { useModuleConfigStore } from "@/store/module-config-store"
import type { ModuleFormValues } from "@/components/generator/schema"

interface SavedConfigsGridProps {
    onOpenInGenerator: (config: ModuleFormValues) => void
}

export function SavedConfigsGrid({ onOpenInGenerator }: SavedConfigsGridProps) {
    const { configs, removeConfig } = useModuleConfigStore()
    const entries = Object.entries(configs)

    if (entries.length === 0) {
        return (
            <div className="flex flex-col items-center justify-center py-8 text-muted-foreground">
                <p className="text-sm">Aucune configuration sauvegardée.</p>
                <p className="mt-1 text-xs">
                    Sauvegardez vos configs depuis le générateur (Cmd+S).
                </p>
            </div>
        )
    }

    return (
        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {entries.map(([name, config]) => (
                <Card key={name} className="relative">
                    <CardHeader className="pb-2">
                        <div className="flex items-start justify-between gap-2">
                            <CardTitle className="font-mono text-sm truncate">
                                {name}
                            </CardTitle>
                            <Badge variant={config.prestashopVersion === "9" ? "default" : "secondary"} className="shrink-0">
                                PS {config.prestashopVersion}
                            </Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div className="flex flex-wrap gap-1.5 mb-3">
                            {config.entities.length > 0 && (
                                <Badge variant="outline" className="text-[10px] px-1.5 py-0">
                                    {config.entities.length} entité{config.entities.length > 1 ? "s" : ""}
                                </Badge>
                            )}
                            {config.adminControllers.length > 0 && (
                                <Badge variant="outline" className="text-[10px] px-1.5 py-0">
                                    {config.adminControllers.length} ctrl
                                </Badge>
                            )}
                            {config.hooks.length > 0 && (
                                <Badge variant="outline" className="text-[10px] px-1.5 py-0">
                                    {config.hooks.length} hook{config.hooks.length > 1 ? "s" : ""}
                                </Badge>
                            )}
                            {config.tables.length > 0 && (
                                <Badge variant="outline" className="text-[10px] px-1.5 py-0">
                                    {config.tables.length} table{config.tables.length > 1 ? "s" : ""}
                                </Badge>
                            )}
                        </div>
                        <div className="flex gap-2">
                            <Button
                                size="sm"
                                variant="outline"
                                className="flex-1 text-xs"
                                onClick={() => onOpenInGenerator(config)}
                            >
                                <ExternalLink className="h-3 w-3" />
                                Ouvrir
                            </Button>
                            <Button
                                size="sm"
                                variant="ghost"
                                className="text-muted-foreground hover:text-destructive"
                                onClick={() => {
                                    if (confirm(`Supprimer la config "${name}" ?`)) {
                                        removeConfig(name)
                                    }
                                }}
                            >
                                <Trash2 className="h-3 w-3" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            ))}
        </div>
    )
}
