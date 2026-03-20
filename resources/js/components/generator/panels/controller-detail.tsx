import { useState } from "react"
import { Control, UseFormSetValue, useFieldArray } from "react-hook-form"
import { Plus, Trash2, Settings, Link2, Link2Off } from "lucide-react"
import { v4 as uuidv4 } from "uuid"

import { cn, ucfirst } from "@/lib/utils"
import {
    ModuleFormValues,
    AdminController,
    FrontController,
    Entity,
    ConfigField,
    configFieldTypes,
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
import { Switch } from "@/components/ui/switch"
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
import { FieldEditor } from "@/components/generator/shared/field-editor"

export interface ControllerDetailProps {
    control: Control<ModuleFormValues>
    controllerType: "admin" | "front"
    controllerIndex: number
    controller: AdminController | FrontController
    entities: Entity[]
    setValue: UseFormSetValue<ModuleFormValues>
    onDelete: () => void
}

function isAdminController(
    controller: AdminController | FrontController,
    type: "admin" | "front",
): controller is AdminController {
    return type === "admin"
}

function formatAdminName(name: string): string {
    let formatted = name.replace(/\s+/g, "")
    formatted = ucfirst(formatted)
    if (!formatted.startsWith("Admin")) {
        formatted = "Admin" + formatted
    }
    if (!formatted.endsWith("Controller")) {
        formatted = formatted + "Controller"
    }
    return formatted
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
    const [editingFieldId, setEditingFieldId] = useState<string | null>(
        null,
    )

    const basePath =
        controllerType === "admin"
            ? (`adminControllers.${controllerIndex}` as const)
            : (`frontControllers.${controllerIndex}` as const)

    const configFieldsPath =
        `adminControllers.${controllerIndex}.configFields` as const

    const {
        fields: configFields,
        append: appendConfigField,
        remove: removeConfigField,
    } = useFieldArray({
        control,
        name: configFieldsPath,
    })

    const isAdmin = isAdminController(controller, controllerType)
    const adminController = isAdmin ? controller : null

    function handleNameBlur(value: string) {
        if (controllerType === "admin" && value) {
            const formatted = formatAdminName(value)
            setValue(`${basePath}.name` as any, formatted)
        }
    }

    function handleLinkedToEntityChange(checked: boolean) {
        setValue(`${basePath}.linkedToEntity` as any, checked)
        if (!checked) {
            setValue(`${basePath}.entityId` as any, "")
        }
        if (checked && isAdmin) {
            setValue(
                `adminControllers.${controllerIndex}.isConfigController`,
                false,
            )
        }
    }

    function handleIsConfigControllerChange(checked: boolean) {
        if (!isAdmin) return
        setValue(
            `adminControllers.${controllerIndex}.isConfigController`,
            checked,
        )
        if (checked) {
            setValue(`${basePath}.linkedToEntity` as any, false)
            setValue(`${basePath}.entityId` as any, "")
        }
    }

    function handleAddConfigField() {
        const id = uuidv4()
        appendConfigField({
            id,
            name: "",
            type: "text",
            isMultilang: false,
            isMultistore: false,
        } as ConfigField)
        setEditingFieldId(id)
    }

    function handleConfigFieldChange(
        fieldIndex: number,
        updates: Record<string, any>,
    ) {
        Object.entries(updates).forEach(([key, value]) => {
            setValue(
                `${configFieldsPath}.${fieldIndex}.${key}` as any,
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
                                    Nom du controller
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder={
                                            controllerType === "admin"
                                                ? "AdminMonController"
                                                : "MonController"
                                        }
                                        {...field}
                                        onBlur={(e) => {
                                            field.onBlur()
                                            handleNameBlur(e.target.value)
                                        }}
                                        className="border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600"
                                    />
                                </FormControl>
                                {controllerType === "admin" &&
                                    field.value && (
                                        <p className="text-xs text-zinc-500">
                                            Nom formaté :{" "}
                                            <span className="font-mono text-zinc-400">
                                                {formatAdminName(
                                                    field.value,
                                                )}
                                            </span>
                                        </p>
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

            {/* Sidebar & Header titles (admin only) */}
            {isAdmin && (
                <div className="mb-6 grid grid-cols-2 gap-4">
                    <FormField
                        control={control}
                        name={
                            `adminControllers.${controllerIndex}.sidebarTitle` as any
                        }
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel className="text-zinc-300">
                                    Titre sidebar
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder={
                                            controller.name
                                                ? controller.name
                                                      .replace(/^Admin/, "")
                                                      .replace(
                                                          /Controller$/,
                                                          "",
                                                      )
                                                : "Auto"
                                        }
                                        {...field}
                                        value={field.value ?? ""}
                                        className="border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                    <FormField
                        control={control}
                        name={
                            `adminControllers.${controllerIndex}.headerTitle` as any
                        }
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel className="text-zinc-300">
                                    Titre page (header)
                                </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="Auto"
                                        {...field}
                                        value={field.value ?? ""}
                                        className="border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                </div>
            )}

            {/* Entity linking */}
            <div className="mb-6 border-t border-zinc-800 pt-6">
                <h4 className="mb-4 text-sm font-medium text-zinc-300">
                    Liaison entité
                </h4>
                <div className="space-y-4">
                    <div
                        className={cn(
                            "flex items-center justify-between rounded-lg border p-4",
                            controller.linkedToEntity
                                ? "border-violet-500/30 bg-violet-500/5"
                                : "border-zinc-700 bg-zinc-900/50",
                        )}
                    >
                        <div className="flex items-center gap-3">
                            {controller.linkedToEntity ? (
                                <Link2 className="h-4 w-4 text-violet-400" />
                            ) : (
                                <Link2Off className="h-4 w-4 text-zinc-500" />
                            )}
                            <div className="space-y-0.5">
                                <p className="text-sm text-zinc-300">
                                    Lié à une entité
                                </p>
                                <p className="text-xs text-zinc-500">
                                    Génère un CRUD lié à l'entité
                                    sélectionnée
                                </p>
                            </div>
                        </div>
                        <Switch
                            checked={controller.linkedToEntity}
                            onCheckedChange={handleLinkedToEntityChange}
                            disabled={
                                isAdmin &&
                                adminController?.isConfigController === true
                            }
                        />
                    </div>

                    {controller.linkedToEntity && (
                        <div className="pl-4">
                            <label className="mb-1.5 block text-xs text-zinc-500">
                                Entité
                            </label>
                            <Select
                                value={controller.entityId || ""}
                                onValueChange={(value) =>
                                    setValue(
                                        `${basePath}.entityId` as any,
                                        value,
                                    )
                                }
                            >
                                <SelectTrigger className="border-zinc-700 bg-zinc-900/50 text-zinc-200">
                                    <SelectValue placeholder="Sélectionner une entité" />
                                </SelectTrigger>
                                <SelectContent className="border-zinc-700 bg-zinc-900">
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
                            {entities.length === 0 && (
                                <p className="mt-1.5 text-xs text-amber-400/80">
                                    Aucune entité définie. Créez-en une
                                    d'abord.
                                </p>
                            )}
                        </div>
                    )}
                </div>
            </div>

            {/* Config controller (admin only) */}
            {isAdmin && (
                <div className="border-t border-zinc-800 pt-6">
                    <h4 className="mb-4 text-sm font-medium text-zinc-300">
                        Configuration
                    </h4>
                    <div className="space-y-4">
                        <div
                            className={cn(
                                "flex items-center justify-between rounded-lg border p-4",
                                adminController?.isConfigController
                                    ? "border-violet-500/30 bg-violet-500/5"
                                    : "border-zinc-700 bg-zinc-900/50",
                            )}
                        >
                            <div className="flex items-center gap-3">
                                <Settings
                                    className={cn(
                                        "h-4 w-4",
                                        adminController?.isConfigController
                                            ? "text-violet-400"
                                            : "text-zinc-500",
                                    )}
                                />
                                <div className="space-y-0.5">
                                    <p className="text-sm text-zinc-300">
                                        Controller de configuration
                                    </p>
                                    <p className="text-xs text-zinc-500">
                                        Page de paramètres du module
                                    </p>
                                </div>
                            </div>
                            <Switch
                                checked={
                                    adminController?.isConfigController ===
                                    true
                                }
                                onCheckedChange={
                                    handleIsConfigControllerChange
                                }
                                disabled={controller.linkedToEntity}
                            />
                        </div>

                        {adminController?.isConfigController && (
                            <div className="space-y-3">
                                <SectionHeader
                                    title="Champs de configuration"
                                    count={configFields.length}
                                    actions={
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            onClick={handleAddConfigField}
                                            className="h-7 gap-1.5 text-xs text-zinc-400 hover:text-violet-400"
                                        >
                                            <Plus className="h-3.5 w-3.5" />
                                            Ajouter
                                        </Button>
                                    }
                                />

                                <div className="space-y-1">
                                    {configFields.length === 0 ? (
                                        <div className="rounded-md border border-dashed border-zinc-700 px-4 py-6 text-center">
                                            <p className="mb-2 text-sm text-zinc-500">
                                                Aucun champ de
                                                configuration
                                            </p>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                onClick={
                                                    handleAddConfigField
                                                }
                                                className="text-xs text-violet-400 hover:text-violet-300"
                                            >
                                                Ajouter un champ
                                            </Button>
                                        </div>
                                    ) : (
                                        configFields.map(
                                            (field, fieldIndex) => (
                                                <div key={field.id}>
                                                    <FieldRow
                                                        name={
                                                            adminController
                                                                .configFields[
                                                                fieldIndex
                                                            ]?.name ||
                                                            "(sans nom)"
                                                        }
                                                        type={
                                                            adminController
                                                                .configFields[
                                                                fieldIndex
                                                            ]?.type ||
                                                            "text"
                                                        }
                                                        badges={[
                                                            ...(adminController
                                                                .configFields[
                                                                fieldIndex
                                                            ]?.isMultilang
                                                                ? [
                                                                      {
                                                                          text: "🌐 multilang",
                                                                      },
                                                                  ]
                                                                : []),
                                                            ...(adminController
                                                                .configFields[
                                                                fieldIndex
                                                            ]?.isMultistore
                                                                ? [
                                                                      {
                                                                          text: "🏪 multistore",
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
                                                                editingFieldId ===
                                                                    field.id
                                                                    ? null
                                                                    : field.id,
                                                            )
                                                        }
                                                    />
                                                    {editingFieldId ===
                                                        field.id && (
                                                        <div className="my-1 ml-2">
                                                            <FieldEditor
                                                                field={
                                                                    adminController
                                                                        .configFields[
                                                                        fieldIndex
                                                                    ]
                                                                }
                                                                fieldTypes={
                                                                    configFieldTypes
                                                                }
                                                                onChange={(
                                                                    updates,
                                                                ) =>
                                                                    handleConfigFieldChange(
                                                                        fieldIndex,
                                                                        updates,
                                                                    )
                                                                }
                                                                onClose={() =>
                                                                    setEditingFieldId(
                                                                        null,
                                                                    )
                                                                }
                                                                showMultilang
                                                                showMultistore
                                                            />
                                                        </div>
                                                    )}
                                                </div>
                                            ),
                                        )
                                    )}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            )}
        </div>
    )
}
