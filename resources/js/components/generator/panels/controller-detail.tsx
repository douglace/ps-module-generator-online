import { useState } from "react";
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form";
import { Plus, Trash2 } from "lucide-react";
import { v4 as uuidv4 } from "uuid";

import { cn, ucfirst } from "@/lib/utils";
import {
    ModuleFormValues,
    AdminController,
    FrontController,
    Entity,
    ConfigField,
    configFieldTypes,
} from "@/components/generator/schema";
import { SectionHeader } from "@/components/generator/shared/section-header";
import { FieldRow } from "@/components/generator/shared/field-row";
import { FieldEditor } from "@/components/generator/shared/field-editor";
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

export interface ControllerDetailProps {
    control: Control<ModuleFormValues>;
    controllerType: "admin" | "front";
    controllerIndex: number;
    controller: AdminController | FrontController;
    entities: Entity[];
    setValue: UseFormSetValue<ModuleFormValues>;
    onDelete: () => void;
}

function isAdminController(
    controller: AdminController | FrontController,
    type: "admin" | "front",
): controller is AdminController {
    return type === "admin";
}

function formatAdminName(name: string): string {
    let formatted = name.replace(/\s+/g, "");
    formatted = ucfirst(formatted);
    if (!formatted.startsWith("Admin")) {
        formatted = "Admin" + formatted;
    }
    if (!formatted.endsWith("Controller")) {
        formatted = formatted + "Controller";
    }
    return formatted;
}

export function ControllerDetail({
    control,
    controllerType,
    controllerIndex,
    controller,
    entities,
    setValue,
    onDelete,
}: ControllerDetailProps) {
    const [editingFieldId, setEditingFieldId] = useState<string | null>(null);

    const basePath =
        controllerType === "admin"
            ? (`adminControllers.${controllerIndex}` as const)
            : (`frontControllers.${controllerIndex}` as const);

    const configFieldsPath =
        `adminControllers.${controllerIndex}.configFields` as const;

    const {
        fields: configFields,
        append: appendConfigField,
        remove: removeConfigField,
    } = useFieldArray({
        control,
        name: configFieldsPath,
    });

    const isAdmin = isAdminController(controller, controllerType);
    const adminController = isAdmin ? controller : null;

    function handleNameBlur(value: string) {
        if (controllerType === "admin" && value) {
            const formatted = formatAdminName(value);
            setValue(`${basePath}.name` as any, formatted);
        }
    }

    function handleLinkedToEntityChange(checked: boolean) {
        setValue(`${basePath}.linkedToEntity` as any, checked);
        if (!checked) {
            setValue(`${basePath}.entityId` as any, "");
        }
        if (checked && isAdmin) {
            setValue(
                `adminControllers.${controllerIndex}.isConfigController`,
                false,
            );
        }
    }

    function handleIsConfigControllerChange(checked: boolean) {
        if (!isAdmin) return;
        setValue(
            `adminControllers.${controllerIndex}.isConfigController`,
            checked,
        );
        if (checked) {
            setValue(`${basePath}.linkedToEntity` as any, false);
            setValue(`${basePath}.entityId` as any, "");
        }
    }

    function handleAddConfigField() {
        const id = uuidv4();
        appendConfigField({
            id,
            name: "",
            type: "text",
            isMultilang: false,
            isMultistore: false,
        } as ConfigField);
        setEditingFieldId(id);
    }

    function handleConfigFieldChange(
        fieldIndex: number,
        updates: Record<string, any>,
    ) {
        Object.entries(updates).forEach(([key, value]) => {
            setValue(
                `${configFieldsPath}.${fieldIndex}.${key}` as any,
                value,
            );
        });
    }

    return (
        <div className="flex flex-col gap-6 p-6">
            <div className="space-y-4">
                <div className="space-y-2">
                    <Label>Nom du controller</Label>
                    <Input
                        value={controller.name}
                        onChange={(e) =>
                            setValue(
                                `${basePath}.name` as any,
                                e.target.value,
                            )
                        }
                        onBlur={(e) => handleNameBlur(e.target.value)}
                        placeholder={
                            controllerType === "admin"
                                ? "AdminMonController"
                                : "MonController"
                        }
                    />
                    {controllerType === "admin" && controller.name && (
                        <p className="text-xs text-muted-foreground">
                            Nom formaté : {formatAdminName(controller.name)}
                        </p>
                    )}
                </div>

                <div className="flex items-center gap-2">
                    <Checkbox
                        id={`${basePath}-linkedToEntity`}
                        checked={controller.linkedToEntity}
                        onCheckedChange={(checked) =>
                            handleLinkedToEntityChange(checked === true)
                        }
                        disabled={
                            isAdmin &&
                            adminController?.isConfigController === true
                        }
                    />
                    <Label htmlFor={`${basePath}-linkedToEntity`}>
                        Lié à une entité
                    </Label>
                </div>

                {controller.linkedToEntity && (
                    <div className="space-y-2 pl-6">
                        <Label>Entité</Label>
                        <Select
                            value={controller.entityId || ""}
                            onValueChange={(value) =>
                                setValue(
                                    `${basePath}.entityId` as any,
                                    value,
                                )
                            }
                        >
                            <SelectTrigger>
                                <SelectValue placeholder="Sélectionner une entité" />
                            </SelectTrigger>
                            <SelectContent>
                                {entities.map((entity) => (
                                    <SelectItem
                                        key={entity.id}
                                        value={entity.id}
                                    >
                                        {entity.name || "Sans nom"}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                )}

                {isAdmin && (
                    <>
                        <div className="flex items-center gap-2">
                            <Checkbox
                                id={`${basePath}-isConfigController`}
                                checked={
                                    adminController?.isConfigController ===
                                    true
                                }
                                onCheckedChange={(checked) =>
                                    handleIsConfigControllerChange(
                                        checked === true,
                                    )
                                }
                                disabled={controller.linkedToEntity}
                            />
                            <Label
                                htmlFor={`${basePath}-isConfigController`}
                            >
                                Controller de configuration
                            </Label>
                        </div>

                        {adminController?.isConfigController && (
                            <div className="space-y-3 rounded-lg border border-border bg-muted/30 p-4">
                                <SectionHeader
                                    title="Champs de configuration"
                                    count={configFields.length}
                                    actions={
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            onClick={handleAddConfigField}
                                            className="h-7 gap-1 text-xs"
                                        >
                                            <Plus className="h-3 w-3" />
                                            Ajouter
                                        </Button>
                                    }
                                />

                                {configFields.length === 0 && (
                                    <p className="text-sm text-muted-foreground">
                                        Aucun champ de configuration.
                                    </p>
                                )}

                                <div className="space-y-1">
                                    {configFields.map((field, fieldIndex) =>
                                        editingFieldId === field.id ? (
                                            <FieldEditor
                                                key={field.id}
                                                field={
                                                    adminController
                                                        .configFields[
                                                        fieldIndex
                                                    ]
                                                }
                                                fieldTypes={configFieldTypes}
                                                onChange={(updates) =>
                                                    handleConfigFieldChange(
                                                        fieldIndex,
                                                        updates,
                                                    )
                                                }
                                                onClose={() =>
                                                    setEditingFieldId(null)
                                                }
                                                showMultilang
                                                showMultistore
                                            />
                                        ) : (
                                            <FieldRow
                                                key={field.id}
                                                name={
                                                    adminController
                                                        .configFields[
                                                        fieldIndex
                                                    ]?.name || "Sans nom"
                                                }
                                                type={
                                                    adminController
                                                        .configFields[
                                                        fieldIndex
                                                    ]?.type || "text"
                                                }
                                                badges={[
                                                    ...(adminController
                                                        .configFields[
                                                        fieldIndex
                                                    ]?.isMultilang
                                                        ? [
                                                              {
                                                                  text: "multilang",
                                                              },
                                                          ]
                                                        : []),
                                                    ...(adminController
                                                        .configFields[
                                                        fieldIndex
                                                    ]?.isMultistore
                                                        ? [
                                                              {
                                                                  text: "multistore",
                                                              },
                                                          ]
                                                        : []),
                                                ]}
                                                onRemove={() =>
                                                    removeConfigField(
                                                        fieldIndex,
                                                    )
                                                }
                                                onClick={() =>
                                                    setEditingFieldId(
                                                        field.id,
                                                    )
                                                }
                                            />
                                        ),
                                    )}
                                </div>
                            </div>
                        )}
                    </>
                )}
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
                    Supprimer ce controller
                </Button>
            </div>
        </div>
    );
}
