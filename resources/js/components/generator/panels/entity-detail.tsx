import { useState } from 'react';
import { Control, UseFormSetValue, useFieldArray } from 'react-hook-form';
import { v4 as uuidv4 } from 'uuid';
import { Entity, EntityField, ModuleFormValues, PrestashopVersion, fieldTypes } from '../schema';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form';
import { Input } from '@/components/ui/input';
import { Checkbox } from '@/components/ui/checkbox';
import { Switch } from '@/components/ui/switch';
import { Button } from '@/components/ui/button';
import { FieldRow } from '../shared/field-row';
import { FieldEditor, FieldEditorField } from '../shared/field-editor';
import { SectionHeader } from '../shared/section-header';
import { Plus, Trash2 } from 'lucide-react';
import { cn } from '@/lib/utils';

interface EntityDetailProps {
    control: Control<ModuleFormValues>;
    entityIndex: number;
    entity: Entity;
    setValue: UseFormSetValue<ModuleFormValues>;
    onDelete: () => void;
    prestashopVersion: PrestashopVersion;
}

export function EntityDetail({
    control,
    entityIndex,
    entity,
    setValue,
    onDelete,
    prestashopVersion,
}: EntityDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(null);

    const { append, remove } = useFieldArray({
        control,
        name: `entities.${entityIndex}.fields`,
    });

    const addField = () => {
        const id = uuidv4();
        append({
            id,
            name: '',
            type: 'string',
            isMultilang: false,
            isRichText: false,
        });
        setEditingFieldId(id);
    };

    const updateField = (fieldIndex: number, updated: FieldEditorField) => {
        setValue(
            `entities.${entityIndex}.fields.${fieldIndex}.name`,
            updated.name,
        );
        setValue(
            `entities.${entityIndex}.fields.${fieldIndex}.type`,
            updated.type as EntityField['type'],
        );
        setValue(
            `entities.${entityIndex}.fields.${fieldIndex}.enumValues`,
            updated.enumValues,
        );
        setValue(
            `entities.${entityIndex}.fields.${fieldIndex}.isMultilang`,
            updated.isMultilang ?? false,
        );
        setValue(
            `entities.${entityIndex}.fields.${fieldIndex}.isRichText`,
            updated.isRichText ?? false,
        );
    };

    const checkboxes = [
        {
            name: `entities.${entityIndex}.isMultilang` as const,
            label: 'Multilangue',
            description: 'Traductions multi-langues',
        },
        {
            name: `entities.${entityIndex}.isMultistore` as const,
            label: 'Multiboutique',
            description: 'Données par boutique',
        },
        {
            name: `entities.${entityIndex}.hasMainImage` as const,
            label: 'Image principale',
            description: 'Image associée',
        },
        {
            name: `entities.${entityIndex}.hasImageGallery` as const,
            label: 'Galerie images',
            description: 'Multi-images avec position/cover',
        },
        {
            name: `entities.${entityIndex}.hasSortPosition` as const,
            label: 'Position',
            description: 'Tri par position',
        },
        {
            name: `entities.${entityIndex}.hasImportExport` as const,
            label: 'Import/Export CSV',
            description: 'Import et export des données',
        },
    ];

    return (
        <div className="p-6">
            {/* Header: name + delete */}
            <div className="mb-6 flex items-start justify-between gap-4">
                <div className="flex-1">
                    <FormField
                        control={control}
                        name={`entities.${entityIndex}.name`}
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel className="text-zinc-300">
                                    Nom de l'entité
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="MonEntite"
                                        {...field}
                                        className={cn(
                                            "border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600",
                                            field.value && !/^[A-Z][a-zA-Z0-9]*$/.test(field.value) && "border-red-500/50 focus-visible:ring-red-500/30"
                                        )}
                                    />
                                </FormControl>
                                {field.value && !/^[A-Z][a-zA-Z0-9]*$/.test(field.value) && (
                                    <p className="text-xs text-red-400">Doit être en PascalCase (ex: MonEntite)</p>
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

            {/* Options checkboxes */}
            <div className="mb-6 flex flex-wrap gap-x-6 gap-y-3">
                {checkboxes.map((cb) => (
                    <FormField
                        key={cb.name}
                        control={control}
                        name={cb.name}
                        render={({ field }) => (
                            <FormItem className="flex items-center gap-2 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value || false}
                                        onCheckedChange={field.onChange}
                                        className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                    />
                                </FormControl>
                                <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                    {cb.label}
                                </FormLabel>
                            </FormItem>
                        )}
                    />
                ))}
            </div>

            {/* API Platform section (PS 9 only) */}
            {prestashopVersion === '9' && (
                <div className="mb-6 border-t border-zinc-800 pt-6">
                    <h4 className="mb-4 text-sm font-medium text-zinc-300">
                        API Platform (PS 9)
                    </h4>
                    <div className="space-y-4">
                        <FormField
                            control={control}
                            name={`entities.${entityIndex}.exposeApi`}
                            render={({ field }) => (
                                <FormItem className="flex items-center justify-between rounded-lg border border-zinc-700 bg-zinc-900/50 p-4">
                                    <div className="space-y-0.5">
                                        <FormLabel className="text-sm text-zinc-300">
                                            Exposer via API Platform
                                        </FormLabel>
                                        <p className="text-xs text-zinc-500">
                                            Génère des endpoints REST CRUD pour cette entité
                                        </p>
                                    </div>
                                    <FormControl>
                                        <Switch
                                            checked={field.value || false}
                                            onCheckedChange={field.onChange}
                                        />
                                    </FormControl>
                                </FormItem>
                            )}
                        />

                        {entity.exposeApi && (
                            <div className="flex flex-wrap gap-x-6 gap-y-3 pl-4">
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.apiGet`}
                                    render={({ field }) => (
                                        <FormItem className="flex items-center gap-2 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value ?? true}
                                                    onCheckedChange={field.onChange}
                                                    className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                                />
                                            </FormControl>
                                            <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                                GET
                                            </FormLabel>
                                        </FormItem>
                                    )}
                                />
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.apiCreate`}
                                    render={({ field }) => (
                                        <FormItem className="flex items-center gap-2 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value ?? true}
                                                    onCheckedChange={field.onChange}
                                                    className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                                />
                                            </FormControl>
                                            <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                                POST
                                            </FormLabel>
                                        </FormItem>
                                    )}
                                />
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.apiUpdate`}
                                    render={({ field }) => (
                                        <FormItem className="flex items-center gap-2 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value ?? true}
                                                    onCheckedChange={field.onChange}
                                                    className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                                />
                                            </FormControl>
                                            <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                                PATCH
                                            </FormLabel>
                                        </FormItem>
                                    )}
                                />
                                <FormField
                                    control={control}
                                    name={`entities.${entityIndex}.apiDelete`}
                                    render={({ field }) => (
                                        <FormItem className="flex items-center gap-2 space-y-0">
                                            <FormControl>
                                                <Checkbox
                                                    checked={field.value ?? true}
                                                    onCheckedChange={field.onChange}
                                                    className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
                                                />
                                            </FormControl>
                                            <FormLabel className="cursor-pointer text-sm text-zinc-400">
                                                DELETE
                                            </FormLabel>
                                        </FormItem>
                                    )}
                                />
                            </div>
                        )}
                    </div>
                </div>
            )}

            {/* Fields section */}
            <div className="border-t border-zinc-800 pt-6">
                <SectionHeader
                    title="Champs"
                    count={entity.fields.length}
                    actions={
                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            onClick={addField}
                            className="h-7 gap-1.5 text-xs text-zinc-400 hover:text-violet-400"
                        >
                            <Plus className="h-3.5 w-3.5" />
                            Ajouter
                        </Button>
                    }
                />

                <div className="mt-3 space-y-1">
                    {entity.fields.length === 0 ? (
                        <div className="rounded-md border border-dashed border-zinc-700 px-4 py-6 text-center">
                            <p className="mb-2 text-sm text-zinc-500">
                                Aucun champ
                            </p>
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                onClick={addField}
                                className="text-xs text-violet-400 hover:text-violet-300"
                            >
                                Ajouter un champ
                            </Button>
                        </div>
                    ) : (
                        entity.fields.map((field, fieldIndex) => (
                            <div key={field.id}>
                                <FieldRow
                                    name={field.name || '(sans nom)'}
                                    type={field.type}
                                    badges={[
                                        ...(field.isMultilang
                                            ? [{ text: '🌐 multilang' }]
                                            : []),
                                        ...(field.isRichText
                                            ? [{ text: '✏️ richtext' }]
                                            : []),
                                    ]}
                                    onRemove={() => remove(fieldIndex)}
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
                                            field={{
                                                id: field.id,
                                                name: field.name,
                                                type: field.type,
                                                enumValues: field.enumValues,
                                                isMultilang: field.isMultilang,
                                                isRichText: field.isRichText,
                                            }}
                                            fieldTypes={fieldTypes}
                                            onChange={(updated) =>
                                                updateField(
                                                    fieldIndex,
                                                    updated,
                                                )
                                            }
                                            onClose={() =>
                                                setEditingFieldId(null)
                                            }
                                            showMultilang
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
    );
}
