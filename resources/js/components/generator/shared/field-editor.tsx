import { cn } from '@/lib/utils';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import { X } from 'lucide-react';

export interface FieldEditorField {
    id: string;
    name: string;
    type: string;
    enumValues?: string;
    isMultilang?: boolean;
    isMultistore?: boolean;
    isRichText?: boolean;
    isRequired?: boolean;
    isUnique?: boolean;
    isLangField?: boolean;
}

interface FieldEditorProps {
    field: FieldEditorField;
    fieldTypes: readonly string[];
    onChange: (field: FieldEditorField) => void;
    onClose: () => void;
    showMultilang?: boolean;
    showMultistore?: boolean;
    showRichText?: boolean;
    showRequired?: boolean;
    showUnique?: boolean;
    showLangField?: boolean;
}

export function FieldEditor({
    field,
    fieldTypes,
    onChange,
    onClose,
    showMultilang = false,
    showMultistore = false,
    showRichText = false,
    showRequired = false,
    showUnique = false,
    showLangField = false,
}: FieldEditorProps) {
    const update = (patch: Partial<FieldEditorField>) => {
        onChange({ ...field, ...patch });
    };

    const hasCheckboxes =
        showMultilang ||
        showMultistore ||
        showRequired ||
        showUnique ||
        showLangField ||
        (showRichText && field.type === 'text');

    return (
        <div className="rounded-lg border border-zinc-700 bg-zinc-800/50 p-3">
            <div className="mb-2 flex items-center justify-between">
                <span className="text-xs font-medium text-zinc-400">
                    Edit field
                </span>
                <button
                    type="button"
                    onClick={onClose}
                    className="flex h-5 w-5 items-center justify-center rounded text-zinc-500 transition-colors hover:bg-zinc-700 hover:text-zinc-300"
                    aria-label="Close editor"
                >
                    <X className="h-3 w-3" />
                </button>
            </div>

            {/* Row 1: Name + Type */}
            <div className="grid grid-cols-2 gap-2">
                <div>
                    <Label
                        htmlFor={`field-name-${field.id}`}
                        className="mb-1 text-xs text-zinc-500"
                    >
                        Name
                    </Label>
                    <Input
                        id={`field-name-${field.id}`}
                        value={field.name}
                        onChange={(e) => update({ name: e.target.value })}
                        placeholder="field_name"
                        className="h-8 border-zinc-700 bg-zinc-900/50 font-mono text-sm text-zinc-200 placeholder:text-zinc-600"
                    />
                </div>
                <div>
                    <Label
                        htmlFor={`field-type-${field.id}`}
                        className="mb-1 text-xs text-zinc-500"
                    >
                        Type
                    </Label>
                    <Select
                        value={field.type}
                        onValueChange={(value) => update({ type: value })}
                    >
                        <SelectTrigger
                            id={`field-type-${field.id}`}
                            className="h-8 border-zinc-700 bg-zinc-900/50 text-sm text-zinc-200"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent className="border-zinc-700 bg-zinc-900">
                            {fieldTypes.map((t) => (
                                <SelectItem key={t} value={t}>
                                    {t}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>
            </div>

            {/* Conditional: Enum values */}
            {field.type === 'enum' && (
                <div className="mt-2">
                    <Label
                        htmlFor={`field-enum-${field.id}`}
                        className="mb-1 text-xs text-zinc-500"
                    >
                        Enum values (comma-separated)
                    </Label>
                    <Input
                        id={`field-enum-${field.id}`}
                        value={field.enumValues ?? ''}
                        onChange={(e) => update({ enumValues: e.target.value })}
                        placeholder="value1, value2, value3"
                        className="h-8 border-zinc-700 bg-zinc-900/50 font-mono text-sm text-zinc-200 placeholder:text-zinc-600"
                    />
                </div>
            )}

            {/* Row 2: Checkboxes */}
            {hasCheckboxes && (
                <div className="mt-3 flex flex-wrap gap-x-4 gap-y-2">
                    {showRequired && (
                        <CheckboxOption
                            id={`field-required-${field.id}`}
                            label="Required"
                            checked={field.isRequired ?? false}
                            onCheckedChange={(v) => update({ isRequired: v })}
                        />
                    )}
                    {showUnique && (
                        <CheckboxOption
                            id={`field-unique-${field.id}`}
                            label="Unique"
                            checked={field.isUnique ?? false}
                            onCheckedChange={(v) => update({ isUnique: v })}
                        />
                    )}
                    {showMultilang && (
                        <CheckboxOption
                            id={`field-multilang-${field.id}`}
                            label="Multilang"
                            checked={field.isMultilang ?? false}
                            onCheckedChange={(v) => update({ isMultilang: v })}
                        />
                    )}
                    {showMultistore && (
                        <CheckboxOption
                            id={`field-multistore-${field.id}`}
                            label="Multistore"
                            checked={field.isMultistore ?? false}
                            onCheckedChange={(v) =>
                                update({ isMultistore: v })
                            }
                        />
                    )}
                    {showLangField && (
                        <CheckboxOption
                            id={`field-lang-${field.id}`}
                            label="Lang field"
                            checked={field.isLangField ?? false}
                            onCheckedChange={(v) => update({ isLangField: v })}
                        />
                    )}
                    {showRichText && field.type === 'text' && (
                        <CheckboxOption
                            id={`field-richtext-${field.id}`}
                            label="Rich text"
                            checked={field.isRichText ?? false}
                            onCheckedChange={(v) => update({ isRichText: v })}
                        />
                    )}
                </div>
            )}
        </div>
    );
}

function CheckboxOption({
    id,
    label,
    checked,
    onCheckedChange,
}: {
    id: string;
    label: string;
    checked: boolean;
    onCheckedChange: (checked: boolean) => void;
}) {
    return (
        <div className="flex items-center gap-1.5">
            <Checkbox
                id={id}
                checked={checked}
                onCheckedChange={(v) => onCheckedChange(v === true)}
                className="h-3.5 w-3.5 border-zinc-600 data-[state=checked]:border-violet-500 data-[state=checked]:bg-violet-500"
            />
            <Label
                htmlFor={id}
                className="cursor-pointer text-xs text-zinc-400"
            >
                {label}
            </Label>
        </div>
    );
}
