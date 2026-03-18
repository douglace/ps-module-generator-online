import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { Puzzle } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import {
    ModuleFormValues,
    Feature,
    pageTypes,
} from "@/components/generator/schema";
import { ItemList } from "@/components/generator/shared/item-list";
import { EmptyState } from "@/components/generator/shared/empty-state";
import { FeatureDetail } from "@/components/generator/panels/feature-detail";

const pageTypeLabels: Record<(typeof pageTypes)[number], string> = {
    product: "Produit",
};

export interface FeaturesPanelProps {
    control: Control<ModuleFormValues>;
    features: Feature[];
    setValue: UseFormSetValue<ModuleFormValues>;
}

export function FeaturesPanel({
    control,
    features,
    setValue,
}: FeaturesPanelProps) {
    const [selectedId, setSelectedId] = useState<string | null>(null);

    const {
        fields,
        append,
        remove,
    } = useFieldArray({ control, name: "features" });

    const selectedFeature = features.find((f) => f.id === selectedId);
    const selectedIndex = features.findIndex((f) => f.id === selectedId);

    function handleAdd() {
        const id = uuidv4();
        append({
            id,
            name: "",
            pageType: "product",
            isMultistore: false,
            fields: [],
        } as Feature);
        setSelectedId(id);
    }

    function handleDelete() {
        if (selectedIndex === -1) return;
        remove(selectedIndex);
        setSelectedId(null);
    }

    function renderItem(feature: Feature) {
        const badges: { text: string; variant?: string }[] = [];

        if (feature.fields.length > 0) {
            badges.push({
                text: `${feature.fields.length} champ${feature.fields.length !== 1 ? "s" : ""}`,
            });
        }

        return {
            id: feature.id,
            label: feature.name || "Nouvelle feature",
            sublabel: pageTypeLabels[feature.pageType] ?? feature.pageType,
            badges: badges.length > 0 ? badges : undefined,
        };
    }

    return (
        <div className="flex h-full overflow-hidden">
            <div className="w-64 border-r border-border">
                <ItemList
                    items={features}
                    selectedId={selectedId}
                    onSelect={setSelectedId}
                    onAdd={handleAdd}
                    renderItem={renderItem}
                    emptyLabel="Aucune feature"
                    addLabel="Ajouter une feature"
                />
            </div>

            <div className="flex-1 overflow-y-auto">
                {selectedFeature && selectedIndex !== -1 ? (
                    <FeatureDetail
                        control={control}
                        featureIndex={selectedIndex}
                        feature={selectedFeature}
                        features={features}
                        setValue={setValue}
                        onDelete={handleDelete}
                    />
                ) : (
                    <EmptyState
                        icon={<Puzzle />}
                        title="Aucune feature sélectionnée"
                        description="Sélectionnez une feature dans la liste ou créez-en une nouvelle."
                    />
                )}
            </div>
        </div>
    );
}
