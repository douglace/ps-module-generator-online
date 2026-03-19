import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { LayoutDashboard, Globe } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import { cn } from "@/lib/utils";
import {
    ModuleFormValues,
    AdminController,
    FrontController,
    Entity,
} from "@/components/generator/schema";
import { ItemList } from "@/components/generator/shared/item-list";
import { EmptyState } from "@/components/generator/shared/empty-state";
import { ControllerDetail } from "@/components/generator/panels/controller-detail";

export interface ControllersPanelProps {
    control: Control<ModuleFormValues>;
    entities: Entity[];
    adminControllers: AdminController[];
    frontControllers: FrontController[];
    setValue: UseFormSetValue<ModuleFormValues>;
}

export function ControllersPanel({
    control,
    entities,
    adminControllers,
    frontControllers,
    setValue,
}: ControllersPanelProps) {
    const [controllerTab, setControllerTab] = useState<"admin" | "front">(
        "admin",
    );
    const [selectedId, setSelectedId] = useState<string | null>(null);

    const {
        fields: adminFields,
        append: appendAdmin,
        remove: removeAdmin,
    } = useFieldArray({ control, name: "adminControllers" });

    const {
        fields: frontFields,
        append: appendFront,
        remove: removeFront,
    } = useFieldArray({ control, name: "frontControllers" });

    const currentControllers =
        controllerTab === "admin" ? adminControllers : frontControllers;

    const selectedController = currentControllers.find(
        (c) => c.id === selectedId,
    );
    const selectedIndex = currentControllers.findIndex(
        (c) => c.id === selectedId,
    );

    function handleAdd() {
        const id = uuidv4();
        if (controllerTab === "admin") {
            appendAdmin({
                id,
                name: "",
                linkedToEntity: false,
                entityId: "",
                isConfigController: false,
                configFields: [],
            } as AdminController);
        } else {
            appendFront({
                id,
                name: "",
                linkedToEntity: false,
                entityId: "",
            } as FrontController);
        }
        setSelectedId(id);
    }

    function handleDelete() {
        if (selectedIndex === -1) return;
        if (controllerTab === "admin") {
            removeAdmin(selectedIndex);
        } else {
            removeFront(selectedIndex);
        }
        setSelectedId(null);
    }

    function renderAdminItem(controller: AdminController) {
        const entity = entities.find((e) => e.id === controller.entityId);
        let sublabel = "";
        if (controller.isConfigController) {
            sublabel = "Configuration";
        } else if (controller.linkedToEntity && entity) {
            sublabel = entity.name;
        }
        return {
            id: controller.id,
            label: controller.name || "Nouveau controller",
            sublabel: sublabel || undefined,
        };
    }

    function renderFrontItem(controller: FrontController) {
        const entity = entities.find((e) => e.id === controller.entityId);
        return {
            id: controller.id,
            label: controller.name || "Nouveau controller",
            sublabel:
                controller.linkedToEntity && entity
                    ? entity.name
                    : undefined,
        };
    }

    return (
        <div className="flex h-full flex-col">
            <div className="flex items-center gap-1 border-b border-zinc-800 p-2">
                <button
                    type="button"
                    onClick={() => {
                        setControllerTab("admin");
                        setSelectedId(null);
                    }}
                    className={cn(
                        "inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition-colors",
                        controllerTab === "admin"
                            ? "bg-violet-500/10 text-violet-400"
                            : "text-zinc-500 hover:bg-zinc-800 hover:text-zinc-300",
                    )}
                >
                    <LayoutDashboard className="h-3.5 w-3.5" />
                    Admin
                    {adminControllers.length > 0 && (
                        <span className="ml-0.5 text-xs tabular-nums opacity-60">
                            {adminControllers.length}
                        </span>
                    )}
                </button>
                <button
                    type="button"
                    onClick={() => {
                        setControllerTab("front");
                        setSelectedId(null);
                    }}
                    className={cn(
                        "inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition-colors",
                        controllerTab === "front"
                            ? "bg-violet-500/10 text-violet-400"
                            : "text-zinc-500 hover:bg-zinc-800 hover:text-zinc-300",
                    )}
                >
                    <Globe className="h-3.5 w-3.5" />
                    Front
                    {frontControllers.length > 0 && (
                        <span className="ml-0.5 text-xs tabular-nums opacity-60">
                            {frontControllers.length}
                        </span>
                    )}
                </button>
            </div>

            <div className="flex flex-1 overflow-hidden">
                <div className="w-64 border-r border-zinc-800 p-3">
                    <ItemList
                        items={currentControllers}
                        selectedId={selectedId}
                        onSelect={setSelectedId}
                        onAdd={handleAdd}
                        renderItem={
                            controllerTab === "admin"
                                ? (item) =>
                                      renderAdminItem(
                                          item as AdminController,
                                      )
                                : (item) =>
                                      renderFrontItem(
                                          item as FrontController,
                                      )
                        }
                        emptyLabel="Aucun controller"
                        addLabel="Ajouter un controller"
                    />
                </div>

                <div className="flex-1 overflow-y-auto">
                    {selectedController && selectedIndex !== -1 ? (
                        <ControllerDetail
                            control={control}
                            controllerType={controllerTab}
                            controllerIndex={selectedIndex}
                            controller={selectedController}
                            entities={entities}
                            setValue={setValue}
                            onDelete={handleDelete}
                        />
                    ) : (
                        <div className="flex h-full items-center justify-center p-6">
                            <EmptyState
                                icon={
                                    controllerTab === "admin"
                                        ? <LayoutDashboard className="h-10 w-10 text-zinc-600" />
                                        : <Globe className="h-10 w-10 text-zinc-600" />
                                }
                                title="Sélectionnez un controller"
                                description={`Choisissez un controller ${controllerTab} dans la liste ou créez-en un nouveau.`}
                                action={{
                                    label: "Nouveau controller",
                                    onClick: handleAdd,
                                }}
                            />
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}
