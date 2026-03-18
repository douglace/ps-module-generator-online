import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { Plus, Trash2 } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import {
    ModuleFormValues,
    Feature,
    FeatureField,
    fieldTypes,
    pageTypes,
} from "@/components/generator/schema";
import { SectionHeader } from "@/components/generator/shared/section-header";
import { FieldRow } from "@/components/generator/shared/field-row";
import { FieldEditor, type FieldEditorField } from "@/components/generator/shared/field-editor";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Checkbox } from "@/components/ui/checkbox";
import { Button } from "@/components/ui/button";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";

const pageTypeLabels: Record<(typeof pageTypes)[number], string> = {
    product: "Produit",
};

export interface FeatureDetailProps {
    control: Control<ModuleFormValues>;
    featureIndex: number;
    feature: Feature;
    setValue: UseFormSetValue<ModuleFormValues>;
    features: Feature[];
    onDelete: () => void;
}

export function FeatureDetail({
    control,
    featureIndex,
    feature,
    setValue,
    features,
    onDelete,
}: FeatureDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(null);

    const basePath = `features.${featureIndex}` as const;
    const fieldsPath = `features.${featureIndex}.fields` as const;

    const {
        fields: featureFields,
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
            isRichText: false,
            isLangField: false,
        } as FeatureField);
        setEditingFieldId(id);
    }

    function handleFieldChange(
        fieldIndex: number,
        updates: FieldEditorField,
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
                    <Label>Nom de la feature</Label>
                    <Input
                        value={feature.name}
                        onChange={(e) =>
                            setValue(
                                `${basePath}.name`,
                                e.target.value,
                            )
                        }
                        placeholder="MaFeature"
                    />
                </div>

                <div className="space-y-2">
                    <Label>Type de page</Label>
                    <Select
                        value={feature.pageType}
                        onValueChange={(value) =>
                            setValue(
                                `${basePath}.pageType` as any,
                                value,
                            )
                        }
                    >
                        <SelectTrigger>
                            <SelectValue placeholder="Sélectionner un type de page" />
                        </SelectTrigger>
                        <SelectContent>
                            {pageTypes.map((pt) => (
                                <SelectItem key={pt} value={pt}>
                                    {pageTypeLabels[pt] ?? pt}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>

                <div className="flex items-center gap-2">
                    <Checkbox
                        id={`${basePath}-isMultistore`}
                        checked={feature.isMultistore}
                        onCheckedChange={(checked) =>
                            setValue(
                                `${basePath}.isMultistore`,
                                checked === true,
                            )
                        }
                    />
                    <Label htmlFor={`${basePath}-isMultistore`}>
                        Multistore
                    </Label>
                </div>

                <div className="space-y-3 rounded-lg border border-border bg-muted/30 p-4">
                    <SectionHeader
                        title="Champs"
                        count={featureFields.length}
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

                    {featureFields.length === 0 && (
                        <p className="text-sm text-muted-foreground">
                            Aucun champ. Ajoutez des champs à cette feature.
                        </p>
                    )}

                    <div className="space-y-1">
                        {featureFields.map((field, fieldIndex) =>
                            editingFieldId === field.id ? (
                                <FieldEditor
                                    key={field.id}
                                    field={feature.fields[fieldIndex]}
                                    fieldTypes={fieldTypes}
                                    onChange={(updates) =>
                                        handleFieldChange(
                                            fieldIndex,
                                            updates,
                                        )
                                    }
                                    onClose={() => setEditingFieldId(null)}
                                    showLangField
                                    showRichText
                                />
                            ) : (
                                <FieldRow
                                    key={field.id}
                                    name={
                                        feature.fields[fieldIndex]?.name ||
                                        "Sans nom"
                                    }
                                    type={
                                        feature.fields[fieldIndex]?.type ||
                                        "string"
                                    }
                                    badges={[
                                        ...(feature.fields[fieldIndex]
                                            ?.isLangField
                                            ? [{ text: "lang" }]
                                            : []),
                                        ...(feature.fields[fieldIndex]
                                            ?.isRichText
                                            ? [{ text: "rich text" }]
                                            : []),
                                    ]}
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
                    Supprimer cette feature
                </Button>
            </div>
        </div>
    );
}
