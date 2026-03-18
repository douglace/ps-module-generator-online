import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { TableProperties } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import { ModuleFormValues, Table } from "@/components/generator/schema";
import { ItemList } from "@/components/generator/shared/item-list";
import { EmptyState } from "@/components/generator/shared/empty-state";
import { TableDetail } from "@/components/generator/panels/table-detail";

export interface TablesPanelProps {
    control: Control<ModuleFormValues>;
    tables: Table[];
    setValue: UseFormSetValue<ModuleFormValues>;
}

export function TablesPanel({ control, tables, setValue }: TablesPanelProps) {
    const [selectedTableId, setSelectedTableId] = useState<string | null>(
        null,
    );

    const {
        fields,
        append,
        remove,
    } = useFieldArray({ control, name: "tables" });

    const selectedTable = tables.find((t) => t.id === selectedTableId);
    const selectedIndex = tables.findIndex((t) => t.id === selectedTableId);

    function handleAdd() {
        const id = uuidv4();
        append({
            id,
            name: "",
            fields: [],
        } as Table);
        setSelectedTableId(id);
    }

    function handleDelete() {
        if (selectedIndex === -1) return;
        remove(selectedIndex);
        setSelectedTableId(null);
    }

    function renderItem(table: Table) {
        return {
            id: table.id,
            label: table.name || "Nouvelle table",
            sublabel: `${table.fields.length} champ${table.fields.length !== 1 ? "s" : ""}`,
        };
    }

    return (
        <div className="flex h-full overflow-hidden">
            <div className="w-64 border-r border-border">
                <ItemList
                    items={tables}
                    selectedId={selectedTableId}
                    onSelect={setSelectedTableId}
                    onAdd={handleAdd}
                    renderItem={renderItem}
                    emptyLabel="Aucune table"
                    addLabel="Ajouter une table"
                />
            </div>

            <div className="flex-1 overflow-y-auto">
                {selectedTable && selectedIndex !== -1 ? (
                    <TableDetail
                        control={control}
                        tableIndex={selectedIndex}
                        table={selectedTable}
                        setValue={setValue}
                        onDelete={handleDelete}
                    />
                ) : (
                    <EmptyState
                        icon={<TableProperties className="h-10 w-10 text-zinc-600" />}
                        title="Aucune table sélectionnée"
                        description="Sélectionnez une table dans la liste ou créez-en une nouvelle."
                    />
                )}
            </div>
        </div>
    );
}
