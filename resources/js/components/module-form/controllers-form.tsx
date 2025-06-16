import { Control, UseFormSetValue } from "react-hook-form"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
import { AdminController, Entity, FrontController, ModuleFormValues } from "./schema"
import { ConfigFieldForm } from "./config-field-form"
import { Button } from "@/components/ui/button"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"
import { Checkbox } from "@/components/ui/checkbox"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import { ucfirst } from "@/lib/utils"

type ControllerType = "admin" | "front"

interface ControllerFormProps {
    type: ControllerType
    title: string
    description: string
    control: Control<ModuleFormValues>
    controllers: AdminController[] | FrontController[]
    entities: Entity[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function ControllerForm({
    type,
    title,
    description,
    control,
    controllers,
    entities,
    setValue,
}: ControllerFormProps) {
    const controllerKey = type === "admin" ? "adminControllers" : "frontControllers"

    // Fonction pour ajouter un nouveau controller
    const addController = () => {
        const newController = {
            id: uuidv4(),
            name: "",
            linkedToEntity: false,
            entityId: undefined,
            ...(type === "admin" && {
                isConfigController: false,
                configFields: [],
            }),
        }

        setValue(controllerKey, [
            ...(controllers as any),
            newController,
        ])
    }

    // Fonction pour supprimer un controller
    const removeController = (index: number) => {
        const updatedControllers = [...controllers]
        updatedControllers.splice(index, 1)
        setValue(controllerKey, updatedControllers as any)
    }

    // Fonction pour formater le nom du controller selon le type
    const formatControllerName = (value: string) => {
        if (type === "admin") {
            // Pour les controllers admin, ajouter le préfixe "Admin" et le suffixe "Controller"
            let cleanValue = value
                .replace(/^Admin/, '') // Supprimer le préfixe s'il existe déjà
                .replace(/Controller$/, '') // Supprimer le suffixe s'il existe déjà
                .trim()

            return cleanValue ? `Admin${ucfirst(cleanValue)}Controller` : ""
        }
        return value
    }

    // Fonction pour extraire le nom de base (sans préfixe/suffixe) pour l'affichage
    const getDisplayValue = (value: string) => {
        if (type === "admin" && value) {
            return value
                .replace(/^Admin/, '')
                .replace(/Controller$/, '')
        }
        return value
    }

    // Placeholder selon le type de controller
    const getPlaceholder = () => {
        return type === "admin" ? "MonController (sera formaté en AdminMonControllerController)" : "MonController"
    }

    return (
        <div className="grid gap-6">
            <div className="flex justify-between items-center">
                <div>
                    <h3 className="text-lg font-medium">{title}</h3>
                    <p className="text-sm text-muted-foreground">{description}</p>
                </div>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    onClick={addController}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter un controller
                </Button>
            </div>

            {controllers.length === 0 ? (
                <div className="text-center p-6 border rounded-lg border-dashed">
                    <p className="text-muted-foreground mb-4">
                        Aucun controller ajouté
                    </p>
                    <Button
                        onClick={addController}
                        variant="secondary"
                        size="sm"
                        className="gap-1"
                    >
                        <PlusCircle className="h-4 w-4" />
                        Ajouter un controller
                    </Button>
                </div>
            ) : (
                <div className="space-y-4">
                    {controllers.map((controller, index) => (
                        <div
                            key={controller.id}
                            className="grid gap-4 p-4 border rounded-md relative"
                        >
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                onClick={() => removeController(index)}
                                className="absolute right-2 top-2 h-7 w-7 text-muted-foreground hover:text-destructive"
                            >
                                <X className="h-4 w-4" />
                            </Button>

                            <FormField
                                control={control}
                                name={`${controllerKey}.${index}.name`}
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel>Nom du controller</FormLabel>
                                        <FormControl>
                                            <Input
                                                placeholder={getPlaceholder()}
                                                value={getDisplayValue(field.value || "")}
                                                onChange={(e) => {
                                                    const formattedValue = formatControllerName(e.target.value)
                                                    field.onChange(formattedValue)
                                                }}
                                            />
                                        </FormControl>
                                        {type === "admin" && field.value && (
                                            <FormDescription>
                                                Nom final: <strong>{field.value}</strong>
                                            </FormDescription>
                                        )}
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <FormField
                                    control={control}
                                    name={`${controllerKey}.${index}.linkedToEntity`}
                                    render={({ field }) => {
                                        const isConfigController = type === "admin" && (controller as AdminController).isConfigController
                                        
                                        return (
                                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                <FormControl>
                                                    <Checkbox
                                                        checked={field.value}
                                                        disabled={isConfigController}
                                                        onCheckedChange={(checked) => {
                                                            field.onChange(checked)
                                                            // Si on coche "lié à une entité" et que c'est un admin controller,
                                                            // on décoche automatiquement "controller de configuration"
                                                            if (checked && type === "admin") {
                                                                setValue(`adminControllers.${index}.isConfigController` as any, false)
                                                            }
                                                        }}
                                                    />
                                                </FormControl>
                                                <div className="space-y-1 leading-none">
                                                    <FormLabel className={isConfigController ? "text-muted-foreground" : ""}>
                                                        Lié à une entité
                                                    </FormLabel>
                                                    <FormDescription>
                                                        {isConfigController 
                                                            ? "Non disponible pour les controllers de configuration"
                                                            : "Ce controller sera associé à une entité spécifique"
                                                        }
                                                    </FormDescription>
                                                </div>
                                            </FormItem>
                                        )
                                    }}
                                />

                                {type === "admin" && (
                                    <FormField
                                        control={control}
                                        name={`adminControllers.${index}.isConfigController` as any}
                                        render={({ field }) => {
                                            const isLinkedToEntity = controller.linkedToEntity
                                            
                                            return (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            disabled={isLinkedToEntity}
                                                            onCheckedChange={(checked) => {
                                                                field.onChange(checked)
                                                                // Si on coche "controller de configuration",
                                                                // on décoche automatiquement "lié à une entité"
                                                                if (checked) {
                                                                    setValue(`adminControllers.${index}.linkedToEntity` as any, false)
                                                                    setValue(`adminControllers.${index}.entityId` as any, undefined)
                                                                }
                                                            }}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel className={isLinkedToEntity ? "text-muted-foreground" : ""}>
                                                            Controller de configuration
                                                        </FormLabel>
                                                        <FormDescription>
                                                            {isLinkedToEntity
                                                                ? "Non disponible pour les controllers liés à une entité"
                                                                : "Ce controller gérera des champs de configuration"
                                                            }
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )
                                        }}
                                    />
                                )}
                            </div>

                            {controller.linkedToEntity && (
                                <FormField
                                    control={control}
                                    name={`${controllerKey}.${index}.entityId`}
                                    render={({ field }) => (
                                        <FormItem>
                                            <FormLabel>Entité liée</FormLabel>
                                            <Select
                                                onValueChange={field.onChange}
                                                defaultValue={field.value}
                                            >
                                                <FormControl>
                                                    <SelectTrigger>
                                                        <SelectValue placeholder="Sélectionner une entité" />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent>
                                                    {entities.length > 0 ? (
                                                        entities.map((entity) => (
                                                            <SelectItem key={entity.id} value={entity.id}>
                                                                {entity.name}
                                                            </SelectItem>
                                                        ))
                                                    ) : (
                                                        <SelectItem value="none" disabled>
                                                            Aucune entité disponible
                                                        </SelectItem>
                                                    )}
                                                </SelectContent>
                                            </Select>
                                            <FormDescription>
                                                Choisissez l'entité que ce controller doit gérer
                                            </FormDescription>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />
                            )}

                            {type === "admin" && (controller as AdminController).isConfigController && (
                                <ConfigFieldForm
                                    control={control}
                                    controllerIndex={index}
                                    configFields={(controller as AdminController).configFields || []}
                                    setValue={setValue}
                                />
                            )}

                            {type === "admin" && (controller as AdminController).isConfigController && (
                                <ConfigFieldForm
                                    control={control}
                                    controllerIndex={index}
                                    configFields={(controller as AdminController).configFields || []}
                                    setValue={setValue}
                                />
                            )}
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
}