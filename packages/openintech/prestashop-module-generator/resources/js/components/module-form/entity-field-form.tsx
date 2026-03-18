import { Control, useFieldArray } from "react-hook-form"
import { Entity, EntityField, ModuleFormValues, fieldTypes } from "./schema"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Button } from "@/components/ui/button"
import { Checkbox } from "@/components/ui/checkbox"
import { PlusCircle, X } from "lucide-react"
import { v4 as uuidv4 } from "uuid"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

interface EntityFieldFormProps {
    control: Control<ModuleFormValues>
    entityIndex: number
    fields: EntityField[]
}

export function EntityFieldForm({ control, entityIndex, fields }: EntityFieldFormProps) {
    const { append, remove } = useFieldArray({
        control,
        name: `entities.${entityIndex}.fields`,
    })

    // Fonction pour ajouter un nouveau champ
    const addField = () => {
        append({
            id: uuidv4(),
            name: "",
            type: "string",
            isMultilang: false,
            isRichText: false,
        })
    }

    return (
        <div className="space-y-4">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-medium">Champs de l'entité</h3>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={addField}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter un champ
                </Button>
            </div>

            {fields.length === 0 ? (
                <div className="text-sm text-muted-foreground rounded-md border border-dashed p-6 flex flex-col items-center justify-center">
                    <p>Aucun champ ajouté</p>
                    <Button
                        type="button"
                        variant="link"
                        onClick={addField}
                        className="mt-2"
                    >
                        Ajouter un champ
                    </Button>
                </div>
            ) : (
                <div className="space-y-4">
                    {fields.map((field, index) => (
                        <div
                            key={field.id}
                            className="grid gap-4 p-4 border rounded-md relative"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => remove(index)}
                                className="absolute right-2 top-2 h-7 w-7 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-4 w-4" />
                            </Button>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${index}.name`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Nom du champ</FormLabel>
                                            <FormControl>
                                                <Input placeholder="monChamp" {...field} />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${index}.type`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Type</FormLabel>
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
                                                    {fieldTypes.map((type) => (
                                                        <SelectItem key={type} value={type}>
                                                            {type.charAt(0).toUpperCase() + type.slice(1)}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            </div>

                            {field.type === "enum" && (
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${index}.enumValues`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Valeurs de l'enum</FormLabel>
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

                            {(field.type === "text") && (
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${index}.isRichText`}
                                    render={({ field }) => (
                                        <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value || false}
                                                    onCheckedChange={field.onChange}
                                                />
                                            </FormControl>
                                            <div className="space-y-1 leading-none">
                                                <FormLabel>Champ enrichi</FormLabel>
                                                <FormDescription>
                                                    Ce champ sera un éditeur de texte enrichi (HTML)
                                                </FormDescription>
                                            </div>
                                        </FormItem>
                                    )}
                                />
                            )}

                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.fields.${index}.isMultilang`}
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
                                                Ce champ aura une valeur différente pour chaque langue
                                            </FormDescription>
                                        </div>
                                    </FormItem>
                                )}
                            />
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
} 