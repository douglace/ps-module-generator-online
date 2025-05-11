import { Control, UseFormSetValue } from "react-hook-form"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
import { AdminController, Entity, FrontController, ModuleFormValues } from "./schema"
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
        setValue(controllerKey, [
            ...(controllers as any),
            {
                id: uuidv4(),
                name: "",
                linkedToEntity: false,
                entityId: undefined,
            },
        ])
    }

    // Fonction pour supprimer un controller
    const removeController = (index: number) => {
        const updatedControllers = [...controllers]
        updatedControllers.splice(index, 1)
        setValue(controllerKey, updatedControllers as any)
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
                                            <Input placeholder="MonController" {...field} />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                )}
                            />

                            <FormField
                                control={control}
                                name={`${controllerKey}.${index}.linkedToEntity`}
                                render={({ field }) => (
                                    <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                        <FormControl>
                                            <Checkbox
                                                checked={field.value}
                                                onCheckedChange={field.onChange}
                                            />
                                        </FormControl>
                                        <div className="space-y-1 leading-none">
                                            <FormLabel>Lié à une entité</FormLabel>
                                            <FormDescription>
                                                Ce controller sera associé à une entité spécifique
                                            </FormDescription>
                                        </div>
                                    </FormItem>
                                )}
                            />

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
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
} 