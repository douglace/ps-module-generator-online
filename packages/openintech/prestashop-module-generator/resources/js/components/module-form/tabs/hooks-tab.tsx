import { Control, UseFormSetValue } from "react-hook-form"
import { Entity, Hook, ModuleFormValues, prestashopHooks } from "../schema"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
import { Button } from "@/components/ui/button"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Checkbox } from "@/components/ui/checkbox"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

interface HooksTabProps {
    control: Control<ModuleFormValues>
    entities: Entity[]
    hooks: Hook[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function HooksTab({ control, entities, hooks, setValue }: HooksTabProps) {
    // Fonction pour ajouter un nouveau hook
    const addHook = () => {
        setValue("hooks", [
            ...hooks,
            {
                id: uuidv4(),
                name: "",
                isCustom: false,
                displayEntity: false,
                entityId: undefined,
            },
        ])
    }

    // Fonction pour supprimer un hook
    const removeHook = (index: number) => {
        const updatedHooks = [...hooks]
        updatedHooks.splice(index, 1)
        setValue("hooks", updatedHooks)
    }

    return (
        <div className="grid gap-6">
            <div className="flex justify-between items-center">
                <div>
                    <h2 className="text-xl font-semibold">Hooks</h2>
                    <p className="text-sm text-muted-foreground">
                        Configurez les hooks auxquels votre module se rattachera
                    </p>
                </div>
                <Button
                    type="button"
                    onClick={addHook}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter un hook
                </Button>
            </div>

            {hooks.length === 0 ? (
                <div className="text-center p-12 border rounded-lg border-dashed">
                    <h3 className="text-lg font-medium mb-2">Aucun hook ajouté</h3>
                    <p className="text-muted-foreground mb-6">
                        Les hooks permettent à votre module d'afficher du contenu à différents endroits
                    </p>
                    <Button onClick={addHook} className="gap-1">
                        <PlusCircle className="h-4 w-4" />
                        Ajouter un hook
                    </Button>
                </div>
            ) : (
                <div className="space-y-4">
                    {hooks.map((hook, index) => (
                        <div
                            key={hook.id}
                            className="grid gap-4 p-6 border rounded-lg relative"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => removeHook(index)}
                                className="absolute right-4 top-4 h-8 w-8 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-4 w-4" />
                            </Button>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div className="space-y-4">
                                    <FormField
                                        control={control}
                                        name={`hooks.${index}.isCustom`}
                                        render={({ field }) => (
                                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                <FormControl>
                                                    <Checkbox
                                                        checked={field.value}
                                                        onCheckedChange={field.onChange}
                                                    />
                                                </FormControl>
                                                <div className="space-y-1 leading-none">
                                                    <FormLabel>Hook personnalisé</FormLabel>
                                                    <FormDescription>
                                                        Utilisez un nom de hook personnalisé au lieu d'un hook PrestaShop standard
                                                    </FormDescription>
                                                </div>
                                            </FormItem>
                                        )}
                                    />

                                    {hook.isCustom ? (
                                        <FormField
                                            control={control}
                                            name={`hooks.${index}.name`}
                                            render={({ field }) => (
                                                <FormItem>
                                                    <FormLabel>Nom du hook personnalisé</FormLabel>
                                                    <FormControl>
                                                        <Input
                                                            placeholder="monHookPersonnalise"
                                                            {...field}
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            )}
                                        />
                                    ) : (
                                        <FormField
                                            control={control}
                                            name={`hooks.${index}.name`}
                                            render={({ field }) => (
                                                <FormItem>
                                                    <FormLabel>Hook PrestaShop</FormLabel>
                                                    <Select
                                                        onValueChange={field.onChange}
                                                        defaultValue={field.value}
                                                    >
                                                        <FormControl>
                                                            <SelectTrigger>
                                                                <SelectValue placeholder="Sélectionner un hook" />
                                                            </SelectTrigger>
                                                        </FormControl>
                                                        <SelectContent>
                                                            {prestashopHooks.map((hookName) => (
                                                                <SelectItem key={hookName} value={hookName}>
                                                                    {hookName}
                                                                </SelectItem>
                                                            ))}
                                                        </SelectContent>
                                                    </Select>
                                                    <FormMessage />
                                                </FormItem>
                                            )}
                                        />
                                    )}
                                </div>

                                <div className="space-y-4">
                                    <FormField
                                        control={control}
                                        name={`hooks.${index}.displayEntity`}
                                        render={({ field }) => (
                                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                <FormControl>
                                                    <Checkbox
                                                        checked={field.value}
                                                        onCheckedChange={field.onChange}
                                                        disabled={entities.length === 0}
                                                    />
                                                </FormControl>
                                                <div className="space-y-1 leading-none">
                                                    <FormLabel>Afficher une entité</FormLabel>
                                                    <FormDescription>
                                                        Ce hook affichera les informations d'une entité spécifique
                                                    </FormDescription>
                                                </div>
                                            </FormItem>
                                        )}
                                    />

                                    {hook.displayEntity && (
                                        <FormField
                                            control={control}
                                            name={`hooks.${index}.entityId`}
                                            render={({ field }) => (
                                                <FormItem>
                                                    <FormLabel>Entité à afficher</FormLabel>
                                                    <Select
                                                        onValueChange={field.onChange}
                                                        defaultValue={field.value}
                                                    >
                                                        <FormControl>
                                                            <SelectTrigger>
                                                                <SelectValue placeholder="Sélectionner une entité" />
                                                            </SelectTrigger>
                                                        </FormControl>
                                                        <SelectContent>
                                                            {entities.length > 0 ? (
                                                                entities.map((entity) => (
                                                                    <SelectItem key={entity.id} value={entity.id}>
                                                                        {entity.name}
                                                                    </SelectItem>
                                                                ))
                                                            ) : (
                                                                <SelectItem value="none" disabled>
                                                                    Aucune entité disponible
                                                                </SelectItem>
                                                            )}
                                                        </SelectContent>
                                                    </Select>
                                                    <FormDescription>
                                                        Choisissez l'entité dont les informations seront affichées par ce hook
                                                    </FormDescription>
                                                    <FormMessage />
                                                </FormItem>
                                            )}
                                        />
                                    )}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
} 