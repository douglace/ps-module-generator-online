import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { Plus, Trash2 } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import {
    ModuleFormValues,
    Table,
    TableField,
    fieldTypes,
} from "@/components/generator/schema";
import { SectionHeader } from "@/components/generator/shared/section-header";
import { FieldRow } from "@/components/generator/shared/field-row";
import { FieldEditor } from "@/components/generator/shared/field-editor";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Button } from "@/components/ui/button";

export interface TableDetailProps {
    control: Control<ModuleFormValues>;
    tableIndex: number;
    table: Table;
    setValue: UseFormSetValue<ModuleFormValues>;
    onDelete: () => void;
}

export function TableDetail({
    control,
    tableIndex,
    table,
    setValue,
    onDelete,
}: TableDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(null);

    const basePath = `tables.${tableIndex}` as const;
    const fieldsPath = `tables.${tableIndex}.fields` as const;

    const {
        fields: tableFields,
        append: appendField,
        remove: removeField,
    } = useFieldArray({
        control,
        name: fieldsPath,
    });

    function handleAddField() {
        const id = uuidv4();
        appendField({
            id,
            name: "",
            type: "string",
        } as TableField);
        setEditingFieldId(id);
    }

    function handleFieldChange(
        fieldIndex: number,
        updates: Record<string, any>,
    ) {
        Object.entries(updates).forEach(([key, value]) => {
            setValue(
                `${fieldsPath}.${fieldIndex}.${key}` as any,
                value,
            );
        });
    }

    return (
        <div className="flex flex-col gap-6 p-6">
            <div className="space-y-4">
                <div className="space-y-2">
                    <Label>Nom de la table</Label>
                    <Input
                        value={table.name}
                        onChange={(e) =>
                            setValue(
                                `${basePath}.name` as any,
                                e.target.value,
                            )
                        }
                        placeholder="ma_table"
                    />
                </div>

                <div className="space-y-3 rounded-lg border border-border bg-muted/30 p-4">
                    <SectionHeader
                        title="Champs"
                        count={tableFields.length}
                        actions={
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                onClick={handleAddField}
                                className="h-7 gap-1 text-xs"
                            >
                                <Plus className="h-3 w-3" />
                                Ajouter
                            </Button>
                        }
                    />

                    {tableFields.length === 0 && (
                        <p className="text-sm text-muted-foreground">
                            Aucun champ. Ajoutez des champs à cette table.
                        </p>
                    )}

                    <div className="space-y-1">
                        {tableFields.map((field, fieldIndex) =>
                            editingFieldId === field.id ? (
                                <FieldEditor
                                    key={field.id}
                                    field={table.fields[fieldIndex]}
                                    fieldTypes={fieldTypes}
                                    onChange={(updates) =>
                                        handleFieldChange(
                                            fieldIndex,
                                            updates,
                                        )
                                    }
                                    onClose={() => setEditingFieldId(null)}
                                />
                            ) : (
                                <FieldRow
                                    key={field.id}
                                    name={
                                        table.fields[fieldIndex]?.name ||
                                        "Sans nom"
                                    }
                                    type={
                                        table.fields[fieldIndex]?.type ||
                                        "string"
                                    }
                                    onRemove={() => removeField(fieldIndex)}
                                    onClick={() =>
                                        setEditingFieldId(field.id)
                                    }
                                />
                            ),
                        )}
                    </div>
                </div>
            </div>

            <div className="border-t border-border pt-4">
                <Button
                    type="button"
                    variant="destructive"
                    size="sm"
                    onClick={onDelete}
                    className="gap-1.5"
                >
                    <Trash2 className="h-3.5 w-3.5" />
                    Supprimer cette table
                </Button>
            </div>
        </div>
    );
}
