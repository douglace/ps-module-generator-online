import { useCallback, useState } from "react"
import { Upload, FileJson, AlertCircle } from "lucide-react"
import { toast } from "sonner"
import { type UseFormReturn } from "react-hook-form"

import { Button } from "@/components/ui/button"
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog"
import { moduleFormSchema, type ModuleFormValues } from "@/components/generator/schema"

interface ImportConfigDialogProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    form: UseFormReturn<ModuleFormValues>
}

export function ImportConfigDialog({ open, onOpenChange, form }: ImportConfigDialogProps) {
    const [errors, setErrors] = useState<string[]>([])
    const [dragActive, setDragActive] = useState(false)
    const [fileName, setFileName] = useState<string | null>(null)

    const resetState = () => {
        setErrors([])
        setFileName(null)
        setDragActive(false)
    }

    const processFile = useCallback(
        (file: File) => {
            setErrors([])
            setFileName(file.name)

            if (!file.name.endsWith(".json")) {
                setErrors(["Seuls les fichiers .json sont acceptés."])
                return
            }

            const reader = new FileReader()
            reader.onload = (e) => {
                try {
                    const parsed = JSON.parse(e.target?.result as string)
                    const result = moduleFormSchema.safeParse(parsed)

                    if (!result.success) {
                        const messages = result.error.issues.map(
                            (issue) => `${issue.path.join(".")}: ${issue.message}`
                        )
                        setErrors(messages.slice(0, 5))
                        if (messages.length > 5) {
                            setErrors((prev) => [
                                ...prev,
                                `... et ${messages.length - 5} autres erreurs`,
                            ])
                        }
                        return
                    }

                    form.reset(result.data)
                    toast.success("Configuration importée avec succès")
                    onOpenChange(false)
                    resetState()
                } catch {
                    setErrors(["Le fichier n'est pas un JSON valide."])
                }
            }
            reader.readAsText(file)
        },
        [form, onOpenChange],
    )

    const handleDrop = useCallback(
        (e: React.DragEvent) => {
            e.preventDefault()
            setDragActive(false)
            const file = e.dataTransfer.files[0]
            if (file) processFile(file)
        },
        [processFile],
    )

    const handleFileInput = useCallback(
        (e: React.ChangeEvent<HTMLInputElement>) => {
            const file = e.target.files?.[0]
            if (file) processFile(file)
        },
        [processFile],
    )

    return (
        <Dialog
            open={open}
            onOpenChange={(v) => {
                onOpenChange(v)
                if (!v) resetState()
            }}
        >
            <DialogContent className="border-zinc-800 bg-zinc-950 sm:max-w-md">
                <DialogHeader>
                    <DialogTitle className="text-zinc-100">Importer une configuration</DialogTitle>
                    <DialogDescription className="text-zinc-500">
                        Chargez un fichier JSON de configuration de module.
                    </DialogDescription>
                </DialogHeader>

                {/* Drop zone */}
                <div
                    onDragOver={(e) => {
                        e.preventDefault()
                        setDragActive(true)
                    }}
                    onDragLeave={() => setDragActive(false)}
                    onDrop={handleDrop}
                    className={`
                        relative flex flex-col items-center justify-center rounded-lg border-2 border-dashed p-8 transition-colors
                        ${dragActive
                            ? "border-violet-500 bg-violet-500/5"
                            : "border-zinc-700 hover:border-zinc-600"
                        }
                    `}
                >
                    {fileName ? (
                        <FileJson className="h-10 w-10 text-violet-400 mb-3" />
                    ) : (
                        <Upload className="h-10 w-10 text-zinc-500 mb-3" />
                    )}
                    <p className="text-sm text-zinc-300">
                        {fileName || "Glissez un fichier JSON ici"}
                    </p>
                    <p className="mt-1 text-xs text-zinc-500">ou</p>
                    <label>
                        <input
                            type="file"
                            accept=".json"
                            onChange={handleFileInput}
                            className="hidden"
                        />
                        <span className="mt-2 inline-flex cursor-pointer items-center rounded-md bg-zinc-800 px-3 py-1.5 text-xs text-zinc-300 hover:bg-zinc-700 transition-colors">
                            Parcourir
                        </span>
                    </label>
                </div>

                {/* Errors */}
                {errors.length > 0 && (
                    <div className="rounded-md border border-red-500/30 bg-red-500/5 p-3">
                        <div className="flex items-center gap-2 mb-1.5">
                            <AlertCircle className="h-4 w-4 text-red-400" />
                            <span className="text-sm font-medium text-red-400">
                                Erreurs de validation
                            </span>
                        </div>
                        <ul className="space-y-1">
                            {errors.map((error, i) => (
                                <li key={i} className="text-xs text-red-300/80">
                                    {error}
                                </li>
                            ))}
                        </ul>
                    </div>
                )}

                <DialogFooter>
                    <Button
                        variant="outline"
                        onClick={() => {
                            onOpenChange(false)
                            resetState()
                        }}
                        className="border-zinc-700 bg-zinc-900 text-zinc-300 hover:bg-zinc-800"
                    >
                        Annuler
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    )
}
