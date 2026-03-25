import { Control, useFieldArray } from "react-hook-form"
import { Entity, EntityRelation, ModuleFormValues, relationTypes } from "./schema"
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
import { PlusCircle, X, Link2 } from "lucide-react"
import { v4 as uuidv4 } from "uuid"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

interface EntityRelationFormProps {
    control: Control<ModuleFormValues>
    entityIndex: number
    relations: EntityRelation[]
    allEntities: Entity[]
    currentEntityId: string
}

const relationTypeLabels: Record<string, string> = {
    many_to_one: "ManyToOne (N→1)",
    many_to_many: "ManyToMany (N↔N)",
}

export function EntityRelationForm({
    control,
    entityIndex,
    relations,
    allEntities,
    currentEntityId,
}: EntityRelationFormProps) {
    const { append, remove } = useFieldArray({
        control,
        name: `entities.${entityIndex}.relations`,
    })

    // Entités disponibles comme cible (exclure l'entité courante)
    const targetEntities = allEntities.filter((e) => e.id !== currentEntityId && e.name)

    const addRelation = () => {
        append({
            id: uuidv4(),
            targetEntity: "",
            type: "many_to_one",
            fieldName: "",
        })
    }

    return (
        <div className="space-y-4">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-medium flex items-center gap-2">
                    <Link2 className="h-4 w-4" />
                    Relations
                </h3>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={addRelation}
                    className="flex items-center gap-1"
                    disabled={targetEntities.length === 0}
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter une relation
                </Button>
            </div>

            {targetEntities.length === 0 && relations.length === 0 && (
                <p className="text-sm text-muted-foreground">
                    Ajoutez au moins 2 entités pour pouvoir créer des relations.
                </p>
            )}

            {relations.length === 0 && targetEntities.length > 0 && (
                <div className="text-sm text-muted-foreground rounded-md border border-dashed p-4 flex flex-col items-center justify-center">
                    <p>Aucune relation</p>
                    <Button
                        type="button"
                        variant="link"
                        size="sm"
                        onClick={addRelation}
                        className="mt-1"
                    >
                        Ajouter une relation
                    </Button>
                </div>
            )}

            {relations.length > 0 && (
                <div className="space-y-3">
                    {relations.map((relation, relIndex) => (
                        <div
                            key={relation.id}
                            className="grid gap-3 p-4 border rounded-md relative bg-muted/20"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => remove(relIndex)}
                                className="absolute right-2 top-2 h-6 w-6 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-3 w-3" />
                            </Button>

                            <div className="grid grid-cols-1 md:grid-cols-3 gap-3 pr-8">
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.relations.${relIndex}.targetEntity`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel className="text-xs">Entité cible</FormLabel>
                                            <Select
                                                onValueChange={field.onChange}
                                                defaultValue={field.value}
                                            >
                                                <FormControl>
                                                    <SelectTrigger className="h-8 text-sm">
                                                        <SelectValue placeholder="Sélectionner" />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent>
                                                    {targetEntities.map((entity) => (
                                                        <SelectItem key={entity.id} value={entity.name}>
                                                            {entity.name}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.relations.${relIndex}.type`}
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
                                                    {relationTypes.map((type) => (
                                                        <SelectItem key={type} value={type}>
                                                            {relationTypeLabels[type]}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.relations.${relIndex}.fieldName`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel className="text-xs">Nom du champ</FormLabel>
                                            <FormControl>
                                                <Input
                                                    placeholder="category"
                                                    className="h-8 text-sm"
                                                    {...field}
                                                />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            </div>

                            <FormDescription className="text-xs">
                                {relation.type === "many_to_one"
                                    ? `Cette entité aura une FK vers ${relation.targetEntity || "..."} (dropdown dans le formulaire admin)`
                                    : `Table pivot générée entre cette entité et ${relation.targetEntity || "..."} (multi-select dans le formulaire admin)`}
                            </FormDescription>
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
}
