import { Control, UseFormSetValue } from "react-hook-form"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
import { ConfigField, ModuleFormValues, configFieldTypes } from "./schema"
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


interface ConfigFieldFormProps {
    control: Control<ModuleFormValues>
    controllerIndex: number
    configFields: ConfigField[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function ConfigFieldForm({
    control,
    controllerIndex,
    configFields,
    setValue,
}: ConfigFieldFormProps) {
    // Fonction pour ajouter un nouveau champ de configuration
    const addConfigField = () => {
        const newField: ConfigField = {
            id: uuidv4(),
            name: "",
            type: "string",
            isMultilang: false,
            isMultistore: false,
            enumValues: undefined,
        }

        setValue(`adminControllers.${controllerIndex}.configFields`, [
            ...configFields,
            newField,
        ])
    }

    // Fonction pour supprimer un champ de configuration
    const removeConfigField = (fieldIndex: number) => {
        const updatedFields = [...configFields]
        updatedFields.splice(fieldIndex, 1)
        setValue(`adminControllers.${controllerIndex}.configFields`, updatedFields)
    }

    return (
        <div className="mt-4 p-4 border rounded-lg bg-muted/50">
            <div className="flex justify-between items-center mb-4">
                <div>
                    <h4 className="text-sm font-medium">Champs de configuration</h4>
                    <p className="text-xs text-muted-foreground">
                        Définissez les champs de configuration pour ce controller
                    </p>
                </div>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={addConfigField}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-3 w-3" />
                    Ajouter un champ
                </Button>
            </div>

            {configFields.length === 0 ? (
                <div className="text-center p-4 border rounded border-dashed">
                    <p className="text-sm text-muted-foreground mb-2">
                        Aucun champ de configuration ajouté
                    </p>
                    <Button
                        onClick={addConfigField}
                        variant="ghost"
                        size="sm"
                        className="gap-1"
                    >
                        <PlusCircle className="h-3 w-3" />
                        Ajouter un champ
                    </Button>
                </div>
            ) : (
                <div className="space-y-4">
                    {configFields.map((field, fieldIndex) => (
                        <div
                            key={field.id}
                            className="grid gap-4 p-3 border rounded bg-background relative"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => removeConfigField(fieldIndex)}
                                className="absolute right-1 top-1 h-6 w-6 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-3 w-3" />
                            </Button>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <FormField
                                    control={control}
                                    name={`adminControllers.${controllerIndex}.configFields.${fieldIndex}.name`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Nom du champ</FormLabel>
                                            <FormControl>
                                                <Input
                                                    placeholder="nom_du_champ"
                                                    {...field}
                                                />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`adminControllers.${controllerIndex}.configFields.${fieldIndex}.type`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Type de champ</FormLabel>
                                            <Select
                                                onValueChange={field.onChange}
                                                defaultValue={field.value}
                                            >
                                                <FormControl>
                                                    <SelectTrigger>
                                                        <SelectValue placeholder="Sélectionner un type" />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent>
                                                    {configFieldTypes.map((type) => (
                                                        <SelectItem key={type} value={type}>
                                                            {type}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <FormField
                                    control={control}
                                    name={`adminControllers.${controllerIndex}.configFields.${fieldIndex}.isMultilang`}
                                    render={({ field }) => (
                                        <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value}
                                                    onCheckedChange={field.onChange}
                                                />
                                            </FormControl>
                                            <div className="space-y-1 leading-none">
                                                <FormLabel>Champ multilangue</FormLabel>
                                                <FormDescription>
                                                    Ce champ supporte plusieurs langues
                                                </FormDescription>
                                            </div>
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`adminControllers.${controllerIndex}.configFields.${fieldIndex}.isMultistore`}
                                    render={({ field }) => (
                                        <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value}
                                                    onCheckedChange={field.onChange}
                                                />
                                            </FormControl>
                                            <div className="space-y-1 leading-none">
                                                <FormLabel>Champ multi boutique</FormLabel>
                                                <FormDescription>
                                                    Ce champ peut avoir des valeurs différentes par boutique
                                                </FormDescription>
                                            </div>
                                        </FormItem>
                                    )}
                                />
                            </div>

                            {field.type === "enum" && (
                                <FormField
                                    control={control}
                                    name={`adminControllers.${controllerIndex}.configFields.${fieldIndex}.enumValues`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Valeurs de l'énumération</FormLabel>
                                            <FormControl>
                                                <Input
                                                    placeholder="valeur1,valeur2,valeur3"
                                                    {...field}
                                                />
                                            </FormControl>
                                            <FormDescription>
                                                Séparez les valeurs par des virgules
                                            </FormDescription>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            )}
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
}
