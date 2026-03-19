import { useState } from "react"
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form"
import { Plus, Trash2, Store } from "lucide-react"
import { v4 as uuidv4 } from "uuid"

import { cn } from "@/lib/utils"
import {
    ModuleFormValues,
    Feature,
    FeatureField,
    fieldTypes,
    pageTypes,
} from "@/components/generator/schema"
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Checkbox } from "@/components/ui/checkbox"
import { Button } from "@/components/ui/button"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import { SectionHeader } from "@/components/generator/shared/section-header"
import { FieldRow } from "@/components/generator/shared/field-row"
import {
    FieldEditor,
    type FieldEditorField,
} from "@/components/generator/shared/field-editor"

const pageTypeLabels: Record<(typeof pageTypes)[number], string> = {
    product: "Produit",
}

export interface FeatureDetailProps {
    control: Control<ModuleFormValues>
    featureIndex: number
    feature: Feature
    setValue: UseFormSetValue<ModuleFormValues>
    features: Feature[]
    onDelete: () => void
}

export function FeatureDetail({
    control,
    featureIndex,
    feature,
    setValue,
    features,
    onDelete,
}: FeatureDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(
        null,
    )

    const basePath = `features.${featureIndex}` as const
    const fieldsPath = `features.${featureIndex}.fields` as const

    const {
        fields: featureFields,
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
            isRichText: false,
            isLangField: false,
        } as FeatureField)
        setEditingFieldId(id)
    }

    function handleFieldChange(
        fieldIndex: number,
        updates: FieldEditorField,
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
                        name={`${basePath}.name` as any}
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel className="text-zinc-300">
                                    Nom de la feature
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="MaFeature"
                                        {...field}
                                        className="border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600"
                                    />
                                </FormControl>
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

            {/* Options */}
            <div className="mb-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                <div>
                    <label className="mb-1.5 block text-xs text-zinc-500">
                        Type de page
                    </label>
                    <Select
                        value={feature.pageType}
                        onValueChange={(value) =>
                            setValue(
                                `${basePath}.pageType` as any,
                                value,
                            )
                        }
                    >
                        <SelectTrigger className="w-40 border-zinc-700 bg-zinc-900/50 text-zinc-200">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent className="border-zinc-700 bg-zinc-900">
                            {pageTypes.map((pt) => (
                                <SelectItem key={pt} value={pt}>
                                    {pageTypeLabels[pt] ?? pt}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>

                <FormField
                    control={control}
                    name={`${basePath}.isMultistore` as any}
                    render={({ field }) => (
                        <FormItem className="flex items-center gap-2 space-y-0 pt-5">
                            <FormControl>
                                <Checkbox
                                    checked={field.value || false}
                                    onCheckedChange={field.onChange}
                                    className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                />
                            </FormControl>
                            <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                <Store className="mr-1 inline h-3.5 w-3.5" />
                                Multistore
                            </FormLabel>
                        </FormItem>
                    )}
                />
            </div>

            {/* Fields section */}
            <div className="border-t border-zinc-800 pt-6">
                <SectionHeader
                    title="Champs"
                    count={featureFields.length}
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
                    {featureFields.length === 0 ? (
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
                        featureFields.map((field, fieldIndex) => (
                            <div key={field.id}>
                                <FieldRow
                                    name={
                                        feature.fields[fieldIndex]
                                            ?.name || "(sans nom)"
                                    }
                                    type={
                                        feature.fields[fieldIndex]
                                            ?.type || "string"
                                    }
                                    badges={[
                                        ...(feature.fields[fieldIndex]
                                            ?.isLangField
                                            ? [{ text: "🌐 lang" }]
                                            : []),
                                        ...(feature.fields[fieldIndex]
                                            ?.isRichText
                                            ? [{ text: "✏️ richtext" }]
                                            : []),
                                    ]}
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
                                                feature.fields[
                                                    fieldIndex
                                                ]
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
                                            showLangField
                                            showRichText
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
