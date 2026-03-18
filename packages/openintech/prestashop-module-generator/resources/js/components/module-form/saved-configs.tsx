import { useState } from "react"
import { useModuleConfigStore } from "@/store/module-config-store"
import { Button } from "@/components/ui/button"
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog"
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu"
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow
} from "@/components/ui/table"
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from "@/components/ui/alert-dialog"
import { ChevronDown, Edit, Save, Trash2 } from "lucide-react"
import { type ModuleFormValues } from "./schema"

interface SavedConfigsProps {
    onSelect: (config: ModuleFormValues) => void
}

export function SavedConfigs({ onSelect }: SavedConfigsProps) {
    const { getAllConfigs, removeConfig } = useModuleConfigStore()
    const [isOpen, setIsOpen] = useState(false)
    const [configToDelete, setConfigToDelete] = useState<string | null>(null)

    const configs = getAllConfigs()
    const configList = Object.entries(configs)

    const handleDelete = (moduleName: string) => {
        setConfigToDelete(moduleName)
    }

    const confirmDelete = () => {
        if (configToDelete) {
            removeConfig(configToDelete)
            setConfigToDelete(null)
        }
    }

    const handleSelect = (config: ModuleFormValues) => {
        onSelect(config)
        setIsOpen(false)
    }

    return (
        <>
            <Dialog open={isOpen} onOpenChange={setIsOpen}>
                <DialogTrigger asChild>
                    <Button variant="outline" size="sm" className="gap-2">
                        <ChevronDown className="h-4 w-4" />
                        Configurations sauvegardées
                    </Button>
                </DialogTrigger>
                <DialogContent className="sm:max-w-[625px]">
                    <DialogHeader>
                        <DialogTitle>Configurations sauvegardées</DialogTitle>
                        <DialogDescription>
                            Liste des configurations de modules que vous avez enregistrées.
                            Sélectionnez une configuration pour la charger.
                        </DialogDescription>
                    </DialogHeader>

                    {configList.length === 0 ? (
                        <div className="py-6 text-center text-muted-foreground">
                            Aucune configuration sauvegardée
                        </div>
                    ) : (
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Nom du module</TableHead>
                                    <TableHead>Auteur</TableHead>
                                    <TableHead className="w-[100px]">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {configList.map(([moduleName, config]) => (
                                    <TableRow key={moduleName}>
                                        <TableCell>{config.moduleName}</TableCell>
                                        <TableCell>{config.authorName}</TableCell>
                                        <TableCell>
                                            <div className="flex gap-2">
                                                <Button
                                                    variant="ghost"
                                                    size="icon"
                                                    type="button"
                                                    onClick={() => handleSelect(config)}
                                                >
                                                    <Edit className="h-4 w-4" />
                                                </Button>
                                                <Button
                                                    variant="ghost"
                                                    size="icon"
                                                    type="button"
                                                    onClick={() => handleDelete(moduleName)}
                                                >
                                                    <Trash2 className="h-4 w-4" />
                                                </Button>
                                            </div>
                                        </TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>
                    )}
                </DialogContent>
            </Dialog>

            <AlertDialog
                open={configToDelete !== null}
                onOpenChange={(open) => !open && setConfigToDelete(null)}
            >
                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle>Êtes-vous sûr ?</AlertDialogTitle>
                        <AlertDialogDescription>
                            Cette action ne peut pas être annulée. La configuration sera définitivement supprimée.
                        </AlertDialogDescription>
                    </AlertDialogHeader>
                    <AlertDialogFooter>
                        <AlertDialogCancel>Annuler</AlertDialogCancel>
                        <AlertDialogAction onClick={confirmDelete}>Supprimer</AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
        </>
    )
} 