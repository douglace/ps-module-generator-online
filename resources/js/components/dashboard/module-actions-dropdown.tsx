import { router } from "@inertiajs/react"
import { Download, ExternalLink, MoreHorizontal, Trash2 } from "lucide-react"
import { Button } from "@/components/ui/button"
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu"
import type { GeneratedModuleData } from "@/components/dashboard/types"

interface ModuleActionsDropdownProps {
    module: GeneratedModuleData
    onLoadInEditor: (module: GeneratedModuleData) => void
}

export function ModuleActionsDropdown({ module, onLoadInEditor }: ModuleActionsDropdownProps) {
    const handleRegenerate = () => {
        const form = document.createElement("form")
        form.method = "POST"
        form.action = `/modules/${module.id}/regenerate`

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content")
        if (csrf) {
            const input = document.createElement("input")
            input.type = "hidden"
            input.name = "_token"
            input.value = csrf
            form.appendChild(input)
        }

        document.body.appendChild(form)
        form.submit()
    }

    const handleDelete = () => {
        if (confirm("Supprimer ce module de l'historique ?")) {
            router.delete(`/modules/${module.id}`)
        }
    }

    return (
        <DropdownMenu>
            <DropdownMenuTrigger asChild>
                <Button variant="ghost" size="icon" className="h-8 w-8">
                    <MoreHorizontal className="h-4 w-4" />
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end">
                <DropdownMenuItem onClick={handleRegenerate}>
                    <Download className="h-4 w-4" />
                    <span>Re-télécharger</span>
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => onLoadInEditor(module)}>
                    <ExternalLink className="h-4 w-4" />
                    <span>Charger dans l'éditeur</span>
                </DropdownMenuItem>
                <DropdownMenuSeparator />
                <DropdownMenuItem onClick={handleDelete} variant="destructive">
                    <Trash2 className="h-4 w-4" />
                    <span>Supprimer</span>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    )
}
