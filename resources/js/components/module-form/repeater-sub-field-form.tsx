import { Control, useFieldArray } from "react-hook-form"
import { ModuleFormValues, RepeaterSubField, repeaterSubFieldTypes } from "./schema"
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

interface RepeaterSubFieldFormProps {
    control: Control<ModuleFormValues>
    entityIndex: number
    fieldIndex: number
    subFields: RepeaterSubField[]
}

export function RepeaterSubFieldForm({ control, entityIndex, fieldIndex, subFields }: RepeaterSubFieldFormProps) {
    const { append, remove } = useFieldArray({
        control,
        name: `entities.${entityIndex}.fields.${fieldIndex}.repeaterFields`,
    })

    const addSubField = () => {
        append({
            id: uuidv4(),
            name: "",
            type: "string",
            isMultilang: false,
        })
    }

    return (
        <div className="space-y-3">
            <div className="flex justify-between items-center">
                <h4 className="text-sm font-medium">Sous-champs du repeater</h4>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={addSubField}
                    className="flex items-center gap-1 h-7 text-xs"
                >
                    <PlusCircle className="h-3 w-3" />
                    Ajouter
                </Button>
            </div>

            {subFields.length === 0 ? (
                <div className="text-xs text-muted-foreground rounded-md border border-dashed p-4 flex flex-col items-center justify-center">
                    <p>Aucun sous-champ</p>
                    <Button
                        type="button"
                        variant="link"
                        size="sm"
                        onClick={addSubField}
                        className="mt-1 h-auto text-xs"
                    >
                        Ajouter un sous-champ
                    </Button>
                </div>
            ) : (
                <div className="space-y-3">
                    {subFields.map((subField, subIndex) => (
                        <div
                            key={subField.id}
                            className="grid gap-3 p-3 border rounded-md relative bg-muted/30"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => remove(subIndex)}
                                className="absolute right-1 top-1 h-6 w-6 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-3 w-3" />
                            </Button>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-3 pr-6">
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${fieldIndex}.repeaterFields.${subIndex}.name`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel className="text-xs">Nom</FormLabel>
                                            <FormControl>
                                                <Input placeholder="monSousChamp" className="h-8 text-sm" {...field} />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${fieldIndex}.repeaterFields.${subIndex}.type`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel className="text-xs">Type</FormLabel>
                                            <Select
                                                onValueChange={field.onChange}
                                                defaultValue={field.value}
                                            >
                                                <FormControl>
                                                    <SelectTrigger className="h-8 text-sm">
                                                        <SelectValue placeholder="Type" />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent>
                                                    {repeaterSubFieldTypes.map((type) => (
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

                            {subField.type === "enum" && (
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.fields.${fieldIndex}.repeaterFields.${subIndex}.enumValues`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel className="text-xs">Valeurs de l'enum</FormLabel>
                                            <FormControl>
                                                <Input
                                                    placeholder="valeur1,valeur2,valeur3"
                                                    className="h-8 text-sm"
                                                    {...field}
                                                />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            )}

                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.fields.${fieldIndex}.repeaterFields.${subIndex}.isMultilang`}
                                render={({ field }) => (
                                    <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                        <FormControl>
                                            <Checkbox
                                                checked={field.value}
                                                onCheckedChange={field.onChange}
                                            />
                                        </FormControl>
                                        <div className="space-y-1 leading-none">
                                            <FormLabel className="text-xs">Multilangue</FormLabel>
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
