import { useState } from "react"
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form"
import { Plus, Trash2 } from "lucide-react"
import { v4 as uuidv4 } from "uuid"

import { cn } from "@/lib/utils"
import {
    ModuleFormValues,
    Table,
    TableField,
    fieldTypes,
} from "@/components/generator/schema"
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Button } from "@/components/ui/button"
import { SectionHeader } from "@/components/generator/shared/section-header"
import { FieldRow } from "@/components/generator/shared/field-row"
import { FieldEditor } from "@/components/generator/shared/field-editor"

export interface TableDetailProps {
    control: Control<ModuleFormValues>
    tableIndex: number
    table: Table
    setValue: UseFormSetValue<ModuleFormValues>
    onDelete: () => void
}

const snakeCaseRegex = /^[a-z][a-z0-9_]*$/

export function TableDetail({
    control,
    tableIndex,
    table,
    setValue,
    onDelete,
}: TableDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(
        null,
    )

    const fieldsPath = `tables.${tableIndex}.fields` as const

    const {
        fields: tableFields,
        append: appendField,
        remove: removeField,
    } = useFieldArray({
        control,
        name: fieldsPath,
    })

    function handleAddField() {
        const id = uuidv4()
        appendField({
            id,
            name: "",
            type: "string",
        } as TableField)
        setEditingFieldId(id)
    }

    function handleFieldChange(
        fieldIndex: number,
        updates: Record<string, any>,
    ) {
        Object.entries(updates).forEach(([key, value]) => {
            setValue(
                `${fieldsPath}.${fieldIndex}.${key}` as any,
                value,
            )
        })
    }

    return (
        <div className="p-6">
            {/* Header: name + delete */}
            <div className="mb-6 flex items-start justify-between gap-4">
                <div className="flex-1">
                    <FormField
                        control={control}
                        name={`tables.${tableIndex}.name`}
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel className="text-zinc-300">
                                    Nom de la table
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="ma_table"
                                        {...field}
                                        className={cn(
                                            "border-zinc-700 bg-zinc-900/50 font-mono text-zinc-200 placeholder:text-zinc-600",
                                            field.value &&
                                                !snakeCaseRegex.test(
                                                    field.value,
                                                ) &&
                                                "border-red-500/50 focus-visible:ring-red-500/30",
                                        )}
                                    />
                                </FormControl>
                                {field.value &&
                                    !snakeCaseRegex.test(field.value) && (
                                        <p className="text-xs text-red-400">
                                            Doit être en snake_case (ex:
                                            ma_table)
                                        </p>
                                    )}
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                </div>
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    onClick={onDelete}
                    className="mt-6 text-zinc-500 hover:bg-red-500/10 hover:text-red-400"
                >
                    <Trash2 className="mr-1.5 h-3.5 w-3.5" />
                    Supprimer
                </Button>
            </div>

            {/* Fields section */}
            <div className="border-t border-zinc-800 pt-6">
                <SectionHeader
                    title="Champs"
                    count={tableFields.length}
                    actions={
                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            onClick={handleAddField}
                            className="h-7 gap-1.5 text-xs text-zinc-400 hover:text-violet-400"
                        >
                            <Plus className="h-3.5 w-3.5" />
                            Ajouter
                        </Button>
                    }
                />

                <div className="mt-3 space-y-1">
                    {tableFields.length === 0 ? (
                        <div className="rounded-md border border-dashed border-zinc-700 px-4 py-6 text-center">
                            <p className="mb-2 text-sm text-zinc-500">
                                Aucun champ
                            </p>
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                onClick={handleAddField}
                                className="text-xs text-violet-400 hover:text-violet-300"
                            >
                                Ajouter un champ
                            </Button>
                        </div>
                    ) : (
                        tableFields.map((field, fieldIndex) => (
                            <div key={field.id}>
                                <FieldRow
                                    name={
                                        table.fields[fieldIndex]?.name ||
                                        "(sans nom)"
                                    }
                                    type={
                                        table.fields[fieldIndex]?.type ||
                                        "string"
                                    }
                                    onRemove={() =>
                                        removeField(fieldIndex)
                                    }
                                    onClick={() =>
                                        setEditingFieldId(
                                            editingFieldId === field.id
                                                ? null
                                                : field.id,
                                        )
                                    }
                                />
                                {editingFieldId === field.id && (
                                    <div className="my-1 ml-2">
                                        <FieldEditor
                                            field={
                                                table.fields[fieldIndex]
                                            }
                                            fieldTypes={fieldTypes}
                                            onChange={(updates) =>
                                                handleFieldChange(
                                                    fieldIndex,
                                                    updates,
                                                )
                                            }
                                            onClose={() =>
                                                setEditingFieldId(null)
                                            }
                                        />
                                    </div>
                                )}
                            </div>
                        ))
                    )}
                </div>
            </div>
        </div>
    )
}
