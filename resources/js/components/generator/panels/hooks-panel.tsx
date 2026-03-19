import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { Anchor } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import {
    ModuleFormValues,
    Entity,
    Hook,
} from "@/components/generator/schema";
import { ItemList } from "@/components/generator/shared/item-list";
import { EmptyState } from "@/components/generator/shared/empty-state";
import { HookDetail } from "@/components/generator/panels/hook-detail";

export interface HooksPanelProps {
    control: Control<ModuleFormValues>;
    entities: Entity[];
    hooks: Hook[];
    setValue: UseFormSetValue<ModuleFormValues>;
}

export function HooksPanel({
    control,
    entities,
    hooks,
    setValue,
}: HooksPanelProps) {
    const [selectedId, setSelectedId] = useState<string | null>(null);

    const {
        fields,
        append,
        remove,
    } = useFieldArray({ control, name: "hooks" });

    const selectedHook = hooks.find((h) => h.id === selectedId);
    const selectedIndex = hooks.findIndex((h) => h.id === selectedId);

    function handleAdd() {
        const id = uuidv4();
        append({
            id,
            name: "",
            isCustom: false,
            displayEntity: false,
            entityId: "",
        } as Hook);
        setSelectedId(id);
    }

    function handleDelete() {
        if (selectedIndex === -1) return;
        remove(selectedIndex);
        setSelectedId(null);
    }

    function renderItem(hook: Hook) {
        const entity = entities.find((e) => e.id === hook.entityId);
        const badges: { text: string; variant?: string }[] = [];

        if (hook.isCustom) {
            badges.push({ text: "custom", variant: "outline" });
        }
        if (hook.displayEntity && entity) {
            badges.push({ text: entity.name || "entité" });
        }

        return {
            id: hook.id,
            label: hook.name || "Nouveau hook",
            badges: badges.length > 0 ? badges : undefined,
        };
    }

    return (
        <div className="flex h-full overflow-hidden">
            <div className="w-64 shrink-0 border-r border-zinc-800 p-3">
                <ItemList
                    items={hooks}
                    selectedId={selectedId}
                    onSelect={setSelectedId}
                    onAdd={handleAdd}
                    renderItem={renderItem}
                    emptyLabel="Aucun hook"
                    addLabel="Nouveau hook"
                />
            </div>

            <div className="flex-1 overflow-y-auto">
                {selectedHook && selectedIndex !== -1 ? (
                    <HookDetail
                        control={control}
                        hookIndex={selectedIndex}
                        hook={selectedHook}
                        entities={entities}
                        setValue={setValue}
                        onDelete={handleDelete}
                    />
                ) : (
                    <div className="flex h-full items-center justify-center p-6">
                        <EmptyState
                            icon={<Anchor className="h-10 w-10 text-zinc-600" />}
                            title="Sélectionnez un hook"
                            description="Choisissez un hook dans la liste ou créez-en un nouveau."
                            action={{
                                label: "Nouveau hook",
                                onClick: handleAdd,
                            }}
                        />
                    </div>
                )}
            </div>
        </div>
    );
}
