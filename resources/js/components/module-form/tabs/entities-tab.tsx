import { Control, UseFormSetValue } from "react-hook-form"
import { Checkbox } from "@/components/ui/checkbox"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
import { Entity, ModuleFormValues, PrestashopVersion } from "../schema"
import { EntityRelationForm } from "../entity-relation-form"
import { FrontDisplayConfig } from "../front-display-config"
import { Switch } from "@/components/ui/switch"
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
import { EntityFieldForm } from "../entity-field-form"
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from "@/components/ui/accordion"

interface EntitiesTabProps {
    control: Control<ModuleFormValues>
    entities: Entity[]
    setValue: UseFormSetValue<ModuleFormValues>
    prestashopVersion: PrestashopVersion
}

export function EntitiesTab({ control, entities, setValue, prestashopVersion }: EntitiesTabProps) {
    // Fonction pour ajouter une nouvelle entité
    const addEntity = () => {
        setValue("entities", [
            ...entities,
            {
                id: uuidv4(),
                name: "",
                isMultilang: false,
                isMultistore: false,
                hasMainImage: false,
                hasSortPosition: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [],
            },
        ])
    }

    // Fonction pour supprimer une entité
    const removeEntity = (index: number) => {
        const updatedEntities = [...entities]
        updatedEntities.splice(index, 1)
        setValue("entities", updatedEntities)
    }

    return (
        <div className="grid gap-6">
            <div className="flex justify-between items-center">
                <h2 className="text-xl font-semibold">Entités</h2>
                <Button
                    type="button"
                    onClick={addEntity}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter une entité
                </Button>
            </div>

            {entities.length === 0 ? (
                <div className="text-center p-12 border rounded-lg border-dashed">
                    <h3 className="text-lg font-medium mb-2">Aucune entité ajoutée</h3>
                    <p className="text-muted-foreground mb-6">
                        Ajoutez des entités pour créer la structure de données de votre module
                    </p>
                    <Button onClick={addEntity} className="gap-1">
                        <PlusCircle className="h-4 w-4" />
                        Ajouter une entité
                    </Button>
                </div>
            ) : (
                <Accordion type="multiple" className="space-y-4">
                    {entities.map((entity, index) => (
                        <AccordionItem
                            key={entity.id}
                            value={entity.id}
                            className="border rounded-lg px-6"
                        >
                            <div className="flex items-center justify-between">
                                <AccordionTrigger className="py-4">
                                    <div className="flex flex-col items-start">
                                        <span className="text-lg font-medium">
                                            {entity.name || "Nouvelle entité"}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {entity.fields.length} champ(s)
                                        </span>
                                    </div>
                                </AccordionTrigger>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    onClick={(e) => {
                                        e.stopPropagation()
                                        removeEntity(index)
                                    }}
                                    className="h-8 w-8 mr-2 text-muted-foreground hover:text-destructive"
                                >
                                    <X className="h-4 w-4" />
                                </Button>
                            </div>
                            <AccordionContent className="pb-6 pt-2">
                                <div className="space-y-6">
                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <FormField
                                            control={control}
                                            name={`entities.${index}.name`}
                                            render={({ field }) => (
                                                <FormItem>
                                                    <FormLabel>Nom de l'entité</FormLabel>
                                                    <FormControl>
                                                        <Input placeholder="MonEntite" {...field} />
                                                    </FormControl>
                                                    <FormDescription>
                                                        Par exemple: Product, Customer, Order
                                                    </FormDescription>
                                                    <FormMessage />
                                                </FormItem>
                                            )}
                                        />

                                        <FormField
                                            control={control}
                                            name={`entities.${index}.isMultilang`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0 mt-8">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Entité multilangue</FormLabel>
                                                        <FormDescription>
                                                            L'entité aura des traductions pour différentes langues
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />
                                    </div>

                                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <FormField
                                            control={control}
                                            name={`entities.${index}.isMultistore`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Entité multiboutique</FormLabel>
                                                        <FormDescription>
                                                            L'entité gérera les données pour plusieurs boutiques
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />

                                        <FormField
                                            control={control}
                                            name={`entities.${index}.hasMainImage`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Image principale</FormLabel>
                                                        <FormDescription>
                                                            L'entité aura une image principale
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />

                                        <FormField
                                            control={control}
                                            name={`entities.${index}.hasSortPosition`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Tri par position</FormLabel>
                                                        <FormDescription>
                                                            L'entité pourra être triée par position
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />

                                        <FormField
                                            control={control}
                                            name={`entities.${index}.hasImageGallery`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Galerie d'images</FormLabel>
                                                        <FormDescription>
                                                            L'entité aura une galerie multi-images
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />

                                        {entity.hasImageGallery && (
                                            <FormField
                                                control={control}
                                                name={`entities.${index}.galleryHasLegend`}
                                                render={({ field }) => (
                                                    <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                        <FormControl>
                                                            <Checkbox
                                                                checked={field.value || false}
                                                                onCheckedChange={field.onChange}
                                                            />
                                                        </FormControl>
                                                        <div className="space-y-1 leading-none">
                                                            <FormLabel>Légendes multilangues</FormLabel>
                                                            <FormDescription>
                                                                Chaque image aura un alt/légende par langue
                                                            </FormDescription>
                                                        </div>
                                                    </FormItem>
                                                )}
                                            />
                                        )}

                                        <FormField
                                            control={control}
                                            name={`entities.${index}.hasImportExport`}
                                            render={({ field }) => (
                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                    <FormControl>
                                                        <Checkbox
                                                            checked={field.value || false}
                                                            onCheckedChange={field.onChange}
                                                        />
                                                    </FormControl>
                                                    <div className="space-y-1 leading-none">
                                                        <FormLabel>Import/Export CSV</FormLabel>
                                                        <FormDescription>
                                                            Importer et exporter les données en CSV
                                                        </FormDescription>
                                                    </div>
                                                </FormItem>
                                            )}
                                        />
                                    </div>

                                    {prestashopVersion === "9" && (
                                        <div className="border-t pt-6">
                                            <h4 className="text-sm font-medium mb-4">API Platform (PS 9)</h4>
                                            <div className="space-y-4">
                                                <FormField
                                                    control={control}
                                                    name={`entities.${index}.exposeApi`}
                                                    render={({ field }) => (
                                                        <FormItem className="flex flex-row items-center justify-between rounded-lg border p-4">
                                                            <div className="space-y-0.5">
                                                                <FormLabel className="text-base">
                                                                    Exposer via API Platform
                                                                </FormLabel>
                                                                <FormDescription>
                                                                    Génère des endpoints REST CRUD pour cette entité
                                                                </FormDescription>
                                                            </div>
                                                            <FormControl>
                                                                <Switch
                                                                    checked={field.value || false}
                                                                    onCheckedChange={field.onChange}
                                                                />
                                                            </FormControl>
                                                        </FormItem>
                                                    )}
                                                />

                                                {entity.exposeApi && (
                                                    <div className="grid grid-cols-2 md:grid-cols-4 gap-4 pl-4">
                                                        <FormField
                                                            control={control}
                                                            name={`entities.${index}.apiGet`}
                                                            render={({ field }) => (
                                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                                    <FormControl>
                                                                        <Checkbox
                                                                            checked={field.value ?? true}
                                                                            onCheckedChange={field.onChange}
                                                                        />
                                                                    </FormControl>
                                                                    <FormLabel>GET</FormLabel>
                                                                </FormItem>
                                                            )}
                                                        />
                                                        <FormField
                                                            control={control}
                                                            name={`entities.${index}.apiCreate`}
                                                            render={({ field }) => (
                                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                                    <FormControl>
                                                                        <Checkbox
                                                                            checked={field.value ?? true}
                                                                            onCheckedChange={field.onChange}
                                                                        />
                                                                    </FormControl>
                                                                    <FormLabel>POST</FormLabel>
                                                                </FormItem>
                                                            )}
                                                        />
                                                        <FormField
                                                            control={control}
                                                            name={`entities.${index}.apiUpdate`}
                                                            render={({ field }) => (
                                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                                    <FormControl>
                                                                        <Checkbox
                                                                            checked={field.value ?? true}
                                                                            onCheckedChange={field.onChange}
                                                                        />
                                                                    </FormControl>
                                                                    <FormLabel>PATCH</FormLabel>
                                                                </FormItem>
                                                            )}
                                                        />
                                                        <FormField
                                                            control={control}
                                                            name={`entities.${index}.apiDelete`}
                                                            render={({ field }) => (
                                                                <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                                                    <FormControl>
                                                                        <Checkbox
                                                                            checked={field.value ?? true}
                                                                            onCheckedChange={field.onChange}
                                                                        />
                                                                    </FormControl>
                                                                    <FormLabel>DELETE</FormLabel>
                                                                </FormItem>
                                                            )}
                                                        />
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    )}

                                    <div className="border-t pt-6">
                                        <EntityFieldForm
                                            control={control}
                                            entityIndex={index}
                                            fields={entity.fields}
                                        />
                                    </div>

                                    {entities.length > 1 && (
                                        <div className="border-t pt-6">
                                            <EntityRelationForm
                                                control={control}
                                                entityIndex={index}
                                                relations={entity.relations || []}
                                                allEntities={entities}
                                                currentEntityId={entity.id}
                                            />
                                        </div>
                                    )}

                                    <div className="border-t pt-6">
                                        <FrontDisplayConfig
                                            control={control}
                                            entityIndex={index}
                                            frontDisplay={entity.frontDisplay}
                                        />
                                    </div>
                                </div>
                            </AccordionContent>
                        </AccordionItem>
                    ))}
                </Accordion>
            )}
        </div>
    )
} 