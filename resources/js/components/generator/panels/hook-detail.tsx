import { Control, UseFormSetValue } from "react-hook-form"
import { Trash2, Pen, List, Eye, EyeOff } from "lucide-react"

import { cn } from "@/lib/utils"
import {
    ModuleFormValues,
    Entity,
    Hook,
    prestashopHooks,
} from "@/components/generator/schema"
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Switch } from "@/components/ui/switch"
import { Button } from "@/components/ui/button"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

export interface HookDetailProps {
    control: Control<ModuleFormValues>
    hookIndex: number
    hook: Hook
    entities: Entity[]
    setValue: UseFormSetValue<ModuleFormValues>
    onDelete: () => void
}

const hookNameRegex = /^(display|action)[A-Z][a-zA-Z0-9]*$/

export function HookDetail({
    control,
    hookIndex,
    hook,
    entities,
    setValue,
    onDelete,
}: HookDetailProps) {
    const basePath = `hooks.${hookIndex}` as const

    function handleIsCustomChange(checked: boolean) {
        setValue(`${basePath}.isCustom`, checked)
        setValue(`${basePath}.name`, "")
    }

    function handleDisplayEntityChange(checked: boolean) {
        setValue(`${basePath}.displayEntity`, checked)
        if (!checked) {
            setValue(`${basePath}.entityId`, "")
        }
    }

    return (
        <div className="p-6">
            {/* Header: type toggle + delete */}
            <div className="mb-6 flex items-start justify-between gap-4">
                <div className="flex-1">
                    <h3 className="text-sm font-medium text-zinc-300">
                        {hook.name || "Nouveau hook"}
                    </h3>
                    <p className="mt-0.5 text-xs text-zinc-500">
                        {hook.isCustom
                            ? "Hook personnalisé"
                            : "Hook PrestaShop prédéfini"}
                    </p>
                </div>
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    onClick={onDelete}
                    className="text-zinc-500 hover:bg-red-500/10 hover:text-red-400"
                >
                    <Trash2 className="mr-1.5 h-3.5 w-3.5" />
                    Supprimer
                </Button>
            </div>

            {/* Custom / Predefined toggle */}
            <div className="mb-6">
                <div
                    className={cn(
                        "flex items-center justify-between rounded-lg border p-4",
                        hook.isCustom
                            ? "border-violet-500/30 bg-violet-500/5"
                            : "border-zinc-700 bg-zinc-900/50",
                    )}
                >
                    <div className="flex items-center gap-3">
                        {hook.isCustom ? (
                            <Pen className="h-4 w-4 text-violet-400" />
                        ) : (
                            <List className="h-4 w-4 text-zinc-500" />
                        )}
                        <div className="space-y-0.5">
                            <p className="text-sm text-zinc-300">
                                Hook personnalisé
                            </p>
                            <p className="text-xs text-zinc-500">
                                Définir un nom custom au lieu de
                                sélectionner un hook existant
                            </p>
                        </div>
                    </div>
                    <Switch
                        checked={hook.isCustom}
                        onCheckedChange={handleIsCustomChange}
                    />
                </div>
            </div>

            {/* Hook name */}
            <div className="mb-6 border-t border-zinc-800 pt-6">
                <h4 className="mb-4 text-sm font-medium text-zinc-300">
                    Nom du hook
                </h4>
                {hook.isCustom ? (
                    <FormField
                        control={control}
                        name={`${basePath}.name`}
                        render={({ field }) => (
                            <FormItem>
                                <FormControl>
                                    <Input
                                        placeholder="displayMonHookCustom"
                                        {...field}
                                        className={cn(
                                            "border-zinc-700 bg-zinc-900/50 font-mono text-zinc-200 placeholder:text-zinc-600",
                                            field.value &&
                                                !hookNameRegex.test(
                                                    field.value,
                                                ) &&
                                                "border-red-500/50 focus-visible:ring-red-500/30",
                                        )}
                                    />
                                </FormControl>
                                {field.value &&
                                    !hookNameRegex.test(field.value) && (
                                        <p className="text-xs text-red-400">
                                            Doit commencer par
                                            &quot;display&quot; ou
                                            &quot;action&quot; suivi de
                                            PascalCase
                                        </p>
                                    )}
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                ) : (
                    <Select
                        value={hook.name || ""}
                        onValueChange={(value) =>
                            setValue(`${basePath}.name`, value)
                        }
                    >
                        <SelectTrigger className="border-zinc-700 bg-zinc-900/50 text-zinc-200">
                            <SelectValue placeholder="Sélectionner un hook" />
                        </SelectTrigger>
                        <SelectContent className="max-h-64 border-zinc-700 bg-zinc-900">
                            {prestashopHooks.map((hookName) => (
                                <SelectItem
                                    key={hookName}
                                    value={hookName}
                                >
                                    <span className="font-mono text-xs">
                                        {hookName}
                                    </span>
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                )}
            </div>

            {/* Display entity */}
            <div className="border-t border-zinc-800 pt-6">
                <h4 className="mb-4 text-sm font-medium text-zinc-300">
                    Affichage d'entité
                </h4>
                <div
                    className={cn(
                        "flex items-center justify-between rounded-lg border p-4",
                        hook.displayEntity
                            ? "border-violet-500/30 bg-violet-500/5"
                            : "border-zinc-700 bg-zinc-900/50",
                    )}
                >
                    <div className="flex items-center gap-3">
                        {hook.displayEntity ? (
                            <Eye className="h-4 w-4 text-violet-400" />
                        ) : (
                            <EyeOff className="h-4 w-4 text-zinc-500" />
                        )}
                        <div className="space-y-0.5">
                            <p className="text-sm text-zinc-300">
                                Afficher une entité
                            </p>
                            <p className="text-xs text-zinc-500">
                                Génère le template Twig pour afficher
                                l'entité dans ce hook
                            </p>
                        </div>
                    </div>
                    <Switch
                        checked={hook.displayEntity}
                        onCheckedChange={handleDisplayEntityChange}
                        disabled={entities.length === 0}
                    />
                </div>

                {entities.length === 0 && (
                    <p className="mt-2 text-xs text-amber-400/80">
                        Aucune entité définie. Créez-en une d'abord.
                    </p>
                )}

                {hook.displayEntity && entities.length > 0 && (
                    <div className="mt-4 pl-4">
                        <label className="mb-1.5 block text-xs text-zinc-500">
                            Entité
                        </label>
                        <Select
                            value={hook.entityId || ""}
                            onValueChange={(value) =>
                                setValue(`${basePath}.entityId`, value)
                            }
                        >
                            <SelectTrigger className="border-zinc-700 bg-zinc-900/50 text-zinc-200">
                                <SelectValue placeholder="Sélectionner une entité" />
                            </SelectTrigger>
                            <SelectContent className="border-zinc-700 bg-zinc-900">
                                {entities.map((entity) => (
                                    <SelectItem
                                        key={entity.id}
                                        value={entity.id}
                                    >
                                        {entity.name || "Sans nom"}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                )}
            </div>
        </div>
    )
}
