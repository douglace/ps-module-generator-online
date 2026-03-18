import { Control, UseFormSetValue } from "react-hook-form";
import { Trash2 } from "lucide-react";

import {
    ModuleFormValues,
    Entity,
    Hook,
    prestashopHooks,
} from "@/components/generator/schema";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { cn } from "@/lib/utils";
import { Checkbox } from "@/components/ui/checkbox";
import { Button } from "@/components/ui/button";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";

export interface HookDetailProps {
    control: Control<ModuleFormValues>;
    hookIndex: number;
    hook: Hook;
    entities: Entity[];
    setValue: UseFormSetValue<ModuleFormValues>;
    onDelete: () => void;
}

export function HookDetail({
    control,
    hookIndex,
    hook,
    entities,
    setValue,
    onDelete,
}: HookDetailProps) {
    const basePath = `hooks.${hookIndex}` as const;

    function handleIsCustomChange(checked: boolean) {
        setValue(`${basePath}.isCustom`, checked);
        setValue(`${basePath}.name`, "");
    }

    function handleDisplayEntityChange(checked: boolean) {
        setValue(`${basePath}.displayEntity`, checked);
        if (!checked) {
            setValue(`${basePath}.entityId`, "");
        }
    }

    return (
        <div className="flex flex-col gap-6 p-6">
            <div className="space-y-4">
                <div className="flex items-center gap-2">
                    <Checkbox
                        id={`${basePath}-isCustom`}
                        checked={hook.isCustom}
                        onCheckedChange={(checked) =>
                            handleIsCustomChange(checked === true)
                        }
                    />
                    <Label htmlFor={`${basePath}-isCustom`}>
                        Hook personnalisé
                    </Label>
                </div>

                <div className="space-y-2">
                    <Label>Nom du hook</Label>
                    {hook.isCustom ? (
                        <>
                            <Input
                                value={hook.name}
                                onChange={(e) =>
                                    setValue(`${basePath}.name`, e.target.value)
                                }
                                placeholder="actionMonHookCustom"
                                className={cn(
                                    hook.name && !/^(display|action)[A-Z][a-zA-Z0-9]*$/.test(hook.name) && "border-red-500/50 focus-visible:ring-red-500/30"
                                )}
                            />
                            {hook.name && !/^(display|action)[A-Z][a-zA-Z0-9]*$/.test(hook.name) && (
                                <p className="text-xs text-red-400">
                                    Doit commencer par &quot;display&quot; ou &quot;action&quot; suivi de PascalCase (ex: displayMonHook)
                                </p>
                            )}
                        </>
                    ) : (
                        <Select
                            value={hook.name || ""}
                            onValueChange={(value) =>
                                setValue(`${basePath}.name`, value)
                            }
                        >
                            <SelectTrigger>
                                <SelectValue placeholder="Sélectionner un hook" />
                            </SelectTrigger>
                            <SelectContent>
                                {prestashopHooks.map((hookName) => (
                                    <SelectItem
                                        key={hookName}
                                        value={hookName}
                                    >
                                        {hookName}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    )}
                </div>

                <div className="flex items-center gap-2">
                    <Checkbox
                        id={`${basePath}-displayEntity`}
                        checked={hook.displayEntity}
                        onCheckedChange={(checked) =>
                            handleDisplayEntityChange(checked === true)
                        }
                        disabled={entities.length === 0}
                    />
                    <Label htmlFor={`${basePath}-displayEntity`}>
                        Afficher une entité
                        {entities.length === 0 && (
                            <span className="ml-1 text-xs text-muted-foreground">
                                (aucune entité disponible)
                            </span>
                        )}
                    </Label>
                </div>

                {hook.displayEntity && (
                    <div className="space-y-2 pl-6">
                        <Label>Entité</Label>
                        <Select
                            value={hook.entityId || ""}
                            onValueChange={(value) =>
                                setValue(`${basePath}.entityId`, value)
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
                    Supprimer ce hook
                </Button>
            </div>
        </div>
    );
}
