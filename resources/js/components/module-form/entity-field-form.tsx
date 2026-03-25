import { Control, useFieldArray, useWatch } from "react-hook-form"
import { EntityField, ModuleFormValues, fieldTypes, repeaterModes } from "./schema"
import { RepeaterSubFieldForm } from "./repeater-sub-field-form"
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
import { PlusCircle, X, GripVertical } from "lucide-react"
import { v4 as uuidv4 } from "uuid"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import {
    DndContext,
    closestCenter,
    KeyboardSensor,
    PointerSensor,
    useSensor,
    useSensors,
    type DragEndEvent,
} from "@dnd-kit/core"
import {
    SortableContext,
    sortableKeyboardCoordinates,
    useSortable,
    verticalListSortingStrategy,
} from "@dnd-kit/sortable"
import { CSS } from "@dnd-kit/utilities"
import { restrictToVerticalAxis } from "@dnd-kit/modifiers"

interface EntityFieldFormProps {
    control: Control<ModuleFormValues>
    entityIndex: number
    fields: EntityField[]
}

interface SortableFieldItemProps {
    field: EntityField
    index: number
    entityIndex: number
    control: Control<ModuleFormValues>
    onRemove: (index: number) => void
}

function SortableFieldItem({ field, index, entityIndex, control, onRemove }: SortableFieldItemProps) {
    const {
        attributes,
        listeners,
        setNodeRef,
        transform,
        transition,
        isDragging,
    } = useSortable({ id: field.id })

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
    }

    return (
        <div
            ref={setNodeRef}
            style={style}
            className="grid gap-4 p-4 border rounded-md relative"
        >
            <div
                {...attributes}
                {...listeners}
                className="absolute left-2 top-4 cursor-grab active:cursor-grabbing text-muted-foreground hover:text-foreground"
            >
                <GripVertical className="h-5 w-5" />
            </div>

            <Button
                type="button"
                variant="ghost"
                size="icon"
                onClick={() => onRemove(index)}
                className="absolute right-2 top-2 h-7 w-7 text-muted-foreground hover:text-destructive"
            >
                <X className="h-4 w-4" />
            </Button>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 pl-6">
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
                <div className="pl-6">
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
                </div>
            )}

            {field.type === "text" && (
                <div className="pl-6">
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
                </div>
            )}

            {field.type !== "repeater" && (
                <div className="pl-6">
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
            )}

            {field.type === "repeater" && (
                <div className="pl-6 space-y-4">
                    <FormField
                        control={control}
                        name={`entities.${entityIndex}.fields.${index}.repeaterMode`}
                        render={({ field: modeField }) => (
                            <FormItem>
                                <FormLabel>Mode de stockage</FormLabel>
                                <Select
                                    onValueChange={modeField.onChange}
                                    defaultValue={modeField.value || "sub_entity"}
                                >
                                    <FormControl>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner un mode" />
                                        </SelectTrigger>
                                    </FormControl>
                                    <SelectContent>
                                        {repeaterModes.map((mode) => (
                                            <SelectItem key={mode} value={mode}>
                                                {mode === "sub_entity" ? "Sous-entité (table dédiée)" : "JSON (champ sérialisé)"}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                                <FormDescription>
                                    {(modeField.value || "sub_entity") === "sub_entity"
                                        ? "Crée une table dédiée avec relation OneToMany. Supporte le multilang par item et les requêtes SQL."
                                        : "Stocke les données en JSON. Plus simple mais pas queryable. Idéal pour listes simples (FAQ, liens, tags)."}
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />

                    <div className="border-t pt-4">
                        <RepeaterSubFieldForm
                            control={control}
                            entityIndex={entityIndex}
                            fieldIndex={index}
                            subFields={field.repeaterFields || []}
                        />
                    </div>
                </div>
            )}
        </div>
    )
}

export function EntityFieldForm({ control, entityIndex, fields }: EntityFieldFormProps) {
    const { append, remove, move } = useFieldArray({
        control,
        name: `entities.${entityIndex}.fields`,
    })

    const sensors = useSensors(
        useSensor(PointerSensor, { activationConstraint: { distance: 8 } }),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates }),
    )

    const addField = () => {
        append({
            id: uuidv4(),
            name: "",
            type: "string",
            isMultilang: false,
            isRichText: false,
        })
    }

    const handleDragEnd = (event: DragEndEvent) => {
        const { active, over } = event
        if (over && active.id !== over.id) {
            const oldIndex = fields.findIndex((f) => f.id === active.id)
            const newIndex = fields.findIndex((f) => f.id === over.id)
            if (oldIndex !== -1 && newIndex !== -1) {
                move(oldIndex, newIndex)
            }
        }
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
                <DndContext
                    sensors={sensors}
                    collisionDetection={closestCenter}
                    modifiers={[restrictToVerticalAxis]}
                    onDragEnd={handleDragEnd}
                >
                    <SortableContext
                        items={fields.map((f) => f.id)}
                        strategy={verticalListSortingStrategy}
                    >
                        <div className="space-y-4">
                            {fields.map((field, index) => (
                                <SortableFieldItem
                                    key={field.id}
                                    field={field}
                                    index={index}
                                    entityIndex={entityIndex}
                                    control={control}
                                    onRemove={remove}
                                />
                            ))}
                        </div>
                    </SortableContext>
                </DndContext>
            )}
        </div>
    )
}
