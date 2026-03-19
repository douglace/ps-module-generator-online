import { Badge } from "@/components/ui/badge"
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table"
import { ModuleActionsDropdown } from "@/components/dashboard/module-actions-dropdown"
import type { GeneratedModuleData } from "@/components/dashboard/types"

interface RecentModulesTableProps {
    modules: GeneratedModuleData[]
    onLoadInEditor: (module: GeneratedModuleData) => void
}

function formatFileSize(bytes: number): string {
    if (bytes === 0) return "0 B"
    const k = 1024
    const sizes = ["B", "KB", "MB"]
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(1))} ${sizes[i]}`
}

function formatRelativeDate(dateStr: string): string {
    const date = new Date(dateStr)
    const now = new Date()
    const diffMs = now.getTime() - date.getTime()
    const diffMins = Math.floor(diffMs / 60000)
    const diffHours = Math.floor(diffMs / 3600000)
    const diffDays = Math.floor(diffMs / 86400000)

    if (diffMins < 1) return "à l'instant"
    if (diffMins < 60) return `il y a ${diffMins}min`
    if (diffHours < 24) return `il y a ${diffHours}h`
    if (diffDays < 7) return `il y a ${diffDays}j`
    return date.toLocaleDateString("fr-FR", { day: "numeric", month: "short" })
}

function VersionBadge({ version }: { version: "8" | "9" }) {
    return (
        <Badge
            variant={version === "9" ? "default" : "secondary"}
        >
            PS {version}
        </Badge>
    )
}

export function RecentModulesTable({ modules, onLoadInEditor }: RecentModulesTableProps) {
    if (modules.length === 0) {
        return (
            <div className="flex flex-col items-center justify-center py-12 text-muted-foreground">
                <p className="text-sm">Aucun module généré pour le moment.</p>
                <p className="mt-1 text-xs">Créez votre premier module depuis le générateur.</p>
            </div>
        )
    }

    return (
        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead>Module</TableHead>
                    <TableHead>Version</TableHead>
                    <TableHead>Date</TableHead>
                    <TableHead>Taille</TableHead>
                    <TableHead className="w-10"></TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                {modules.map((module) => (
                    <TableRow key={module.id}>
                        <TableCell>
                            <div>
                                <span className="font-mono text-sm font-medium">
                                    {module.module_name}
                                </span>
                                <p className="text-xs text-muted-foreground mt-0.5">
                                    {module.display_name}
                                </p>
                            </div>
                        </TableCell>
                        <TableCell>
                            <VersionBadge version={module.prestashop_version} />
                        </TableCell>
                        <TableCell className="text-muted-foreground text-sm">
                            {formatRelativeDate(module.created_at)}
                        </TableCell>
                        <TableCell className="text-muted-foreground text-sm font-mono">
                            {formatFileSize(module.file_size)}
                        </TableCell>
                        <TableCell>
                            <ModuleActionsDropdown module={module} onLoadInEditor={onLoadInEditor} />
                        </TableCell>
                    </TableRow>
                ))}
            </TableBody>
        </Table>
    )
}
