import { Control, useFieldArray } from "react-hook-form"
import { TableField, ModuleFormValues, fieldTypes } from "./schema"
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
import { PlusCircle, X } from "lucide-react"
import { v4 as uuidv4 } from "uuid"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

interface TableFieldFormProps {
    control: Control<ModuleFormValues>
    tableIndex: number
    fields: TableField[]
}

export function TableFieldForm({ control, tableIndex, fields }: TableFieldFormProps) {
    const { append, remove } = useFieldArray({
        control,
        name: `tables.${tableIndex}.fields`,
    })

    // Fonction pour ajouter un nouveau champ
    const addField = () => {
        append({
            id: uuidv4(),
            name: "",
            type: "string",
        })
    }

    return (
        <div className="space-y-4">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-medium">Champs de la table</h3>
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
                                    name={`tables.${tableIndex}.fields.${index}.name`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Nom du champ</FormLabel>
                                            <FormControl>
                                                <Input placeholder="mon_champ" {...field} />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`tables.${tableIndex}.fields.${index}.type`}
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
                                    name={`tables.${tableIndex}.fields.${index}.enumValues`}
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
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
} 