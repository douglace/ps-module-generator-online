import { useState } from "react"
import { Plus, X, ChevronDown } from "lucide-react"
import { v4 as uuidv4 } from "uuid"
import { Control, UseFormSetValue } from "react-hook-form"

import { Button } from "@/components/ui/button"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from "@/components/ui/accordion"
import { Checkbox } from "@/components/ui/checkbox"
import { Label } from "@/components/ui/label"
import { FormField, FormItem, FormLabel, FormControl, FormMessage } from "@/components/ui/form"

import { Feature, FeatureField, ModuleFormValues, PageType, fieldTypes, pageTypes } from "../schema"

interface FeaturesTabProps {
    control: Control<ModuleFormValues>
    features: Feature[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function FeaturesTab({ control, features, setValue }: FeaturesTabProps) {
    const [openFeature, setOpenFeature] = useState<string | null>(null)

    // Fonction pour ajouter une nouvelle feature
    const addFeature = () => {
        const newFeature: Feature = {
            id: uuidv4(),
            name: `feature_${features.length + 1}`,
            pageType: "product",
            isMultistore: false,
            fields: [],
        }

        setValue("features", [...features, newFeature])
        setOpenFeature(newFeature.id)
    }

    // Fonction pour supprimer une feature
    const removeFeature = (id: string) => {
        setValue(
            "features",
            features.filter((feature) => feature.id !== id)
        )
    }

    // Fonction pour mettre à jour le nom d'une feature
    const updateFeatureName = (id: string, name: string) => {
        setValue(
            "features",
            features.map((feature) => (feature.id === id ? { ...feature, name } : feature))
        )
    }

    // Fonction pour mettre à jour le type de page d'une feature
    const updateFeaturePageType = (id: string, pageType: PageType) => {
        setValue(
            "features",
            features.map((feature) => (feature.id === id ? { ...feature, pageType } : feature))
        )
    }

    // Fonction pour mettre à jour le statut multiboutique d'une feature
    const updateFeatureMultistore = (id: string, isMultistore: boolean) => {
        setValue(
            "features",
            features.map((feature) => (feature.id === id ? { ...feature, isMultistore } : feature))
        )
    }

    // Fonction pour ajouter un champ à une feature
    const addFieldToFeature = (featureId: string) => {
        const feature = features.find((f) => f.id === featureId)

        if (feature) {
            const newField: FeatureField = {
                id: uuidv4(),
                name: `field_${feature.fields.length + 1}`,
                type: "string",
                isRichText: false,
                isLangField: false,
            }

            setValue(
                "features",
                features.map((f) =>
                    f.id === featureId
                        ? { ...f, fields: [...f.fields, newField] }
                        : f
                )
            )
        }
    }

    // Fonction pour supprimer un champ d'une feature
    const removeFieldFromFeature = (featureId: string, fieldId: string) => {
        setValue(
            "features",
            features.map((feature) =>
                feature.id === featureId
                    ? {
                        ...feature,
                        fields: feature.fields.filter((field) => field.id !== fieldId),
                    }
                    : feature
            )
        )
    }

    // Fonction pour mettre à jour le nom d'un champ
    const updateFieldName = (featureId: string, fieldId: string, name: string) => {
        setValue(
            "features",
            features.map((feature) =>
                feature.id === featureId
                    ? {
                        ...feature,
                        fields: feature.fields.map((field) =>
                            field.id === fieldId ? { ...field, name } : field
                        ),
                    }
                    : feature
            )
        )
    }

    // Fonction pour mettre à jour le type d'un champ
    const updateFieldType = (featureId: string, fieldId: string, type: string) => {
        setValue(
            "features",
            features.map((feature) =>
                feature.id === featureId
                    ? {
                        ...feature,
                        fields: feature.fields.map((field) =>
                            field.id === fieldId
                                ? { ...field, type: type as any, enumValues: type === "enum" ? field.enumValues || "" : undefined }
                                : field
                        ),
                    }
                    : feature
            )
        )
    }

    // Fonction pour mettre à jour les valeurs d'énumération d'un champ
    const updateFieldEnumValues = (featureId: string, fieldId: string, enumValues: string) => {
        setValue(
            "features",
            features.map((feature) =>
                feature.id === featureId
                    ? {
                        ...feature,
                        fields: feature.fields.map((field) =>
                            field.id === fieldId ? { ...field, enumValues } : field
                        ),
                    }
                    : feature
            )
        )
    }

    return (
        <Card>
            <CardHeader>
                <CardTitle>Features pour les pages PrestaShop</CardTitle>
                <CardDescription>
                    Ajoutez des features pour différentes pages de votre boutique PrestaShop :
                    Produit, Catégorie, Marque ou Fournisseur.
                </CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
                <Button
                    variant="outline"
                    size="sm"
                    className="gap-2"
                    onClick={addFeature}
                >
                    <Plus className="h-4 w-4" />
                    Ajouter une feature
                </Button>

                {features.length === 0 ? (
                    <div className="text-center py-4 text-muted-foreground">
                        Aucune feature n'a été ajoutée
                    </div>
                ) : (
                    <Accordion
                        type="single"
                        collapsible
                        value={openFeature || undefined}
                        onValueChange={(value) => setOpenFeature(value)}
                    >
                        {features.map((feature) => (
                            <AccordionItem key={feature.id} value={feature.id}>
                                <AccordionTrigger className="hover:no-underline">
                                    <div className="flex flex-1 items-center justify-between pr-4">
                                        <span>{feature.name}</span>
                                        <span className="text-sm text-muted-foreground">
                                            {feature.pageType.charAt(0).toUpperCase() + feature.pageType.slice(1)}
                                        </span>
                                    </div>
                                </AccordionTrigger>
                                <AccordionContent>
                                    <div className="grid grid-cols-2 gap-4 mb-4">
                                        <div className="space-y-2">
                                            <Label htmlFor={`feature-name-${feature.id}`}>Nom de la feature</Label>
                                            <div className="flex gap-2">
                                                <Input
                                                    id={`feature-name-${feature.id}`}
                                                    value={feature.name}
                                                    onChange={(e) =>
                                                        updateFeatureName(feature.id, e.target.value)
                                                    }
                                                />
                                                <Button
                                                    variant="destructive"
                                                    size="icon"
                                                    onClick={() => removeFeature(feature.id)}
                                                >
                                                    <X className="h-4 w-4" />
                                                </Button>
                                            </div>
                                        </div>
                                        <div className="space-y-2">
                                            <Label htmlFor={`feature-page-type-${feature.id}`}>Type de page</Label>
                                            <Select
                                                value={feature.pageType}
                                                onValueChange={(value) =>
                                                    updateFeaturePageType(feature.id, value as PageType)
                                                }
                                            >
                                                <SelectTrigger id={`feature-page-type-${feature.id}`}>
                                                    <SelectValue placeholder="Sélectionner un type de page" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {pageTypes.map((type) => (
                                                        <SelectItem key={type} value={type}>
                                                            {type === "product"
                                                                ? "Produit"
                                                                : type === "category"
                                                                    ? "Catégorie"
                                                                    : type === "brand"
                                                                        ? "Marque"
                                                                        : "Fournisseur"}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                        </div>
                                    </div>

                                    <div className="mb-4">
                                        <div className="flex items-center space-x-2">
                                            <Checkbox
                                                id={`feature-multistore-${feature.id}`}
                                                checked={feature.isMultistore || false}
                                                onCheckedChange={(checked) =>
                                                    updateFeatureMultistore(feature.id, checked as boolean)
                                                }
                                            />
                                            <Label htmlFor={`feature-multistore-${feature.id}`} className="text-sm">
                                                Feature multiboutique
                                            </Label>
                                        </div>
                                        <p className="text-xs text-muted-foreground mt-1">
                                            La feature gérera les données pour plusieurs boutiques
                                        </p>
                                    </div>

                                    <div className="space-y-4">
                                        <div className="flex items-center justify-between">
                                            <h4 className="text-sm font-medium">Champs</h4>
                                            <Button
                                                variant="outline"
                                                size="sm"
                                                className="gap-2"
                                                onClick={() => addFieldToFeature(feature.id)}
                                            >
                                                <Plus className="h-3 w-3" />
                                                Ajouter un champ
                                            </Button>
                                        </div>

                                        {feature.fields.length === 0 ? (
                                            <div className="text-sm text-muted-foreground py-2">
                                                Aucun champ n'a été ajouté
                                            </div>
                                        ) : (
                                            <div className="space-y-3">
                                                {feature.fields.map((field) => (
                                                    <div
                                                        key={field.id}
                                                        className="grid grid-cols-1 gap-4 items-start border p-3 rounded-md"
                                                    >
                                                        <div className="grid grid-cols-3 gap-4">
                                                            <div className="space-y-2">
                                                                <Label htmlFor={`field-name-${field.id}`}>
                                                                    Nom du champ
                                                                </Label>
                                                                <Input
                                                                    id={`field-name-${field.id}`}
                                                                    value={field.name}
                                                                    onChange={(e) =>
                                                                        updateFieldName(
                                                                            feature.id,
                                                                            field.id,
                                                                            e.target.value
                                                                        )
                                                                    }
                                                                />
                                                            </div>
                                                            <div className="space-y-2">
                                                                <Label htmlFor={`field-type-${field.id}`}>
                                                                    Type de champ
                                                                </Label>
                                                                <Select
                                                                    value={field.type}
                                                                    onValueChange={(value) =>
                                                                        updateFieldType(
                                                                            feature.id,
                                                                            field.id,
                                                                            value
                                                                        )
                                                                    }
                                                                >
                                                                    <SelectTrigger id={`field-type-${field.id}`}>
                                                                        <SelectValue placeholder="Sélectionner un type" />
                                                                    </SelectTrigger>
                                                                    <SelectContent>
                                                                        {fieldTypes.map((type) => (
                                                                            <SelectItem key={type} value={type}>
                                                                                {type === "date"
                                                                                    ? "Date"
                                                                                    : type === "integer"
                                                                                        ? "Entier"
                                                                                        : type === "boolean"
                                                                                            ? "Booléen"
                                                                                            : type === "decimal"
                                                                                                ? "Decimal"
                                                                                                : type === "string"
                                                                                                    ? "Chaîne de caractère"
                                                                                                    : type === "text"
                                                                                                        ? "Text"
                                                                                                        : type === "enum"
                                                                                                            ? "Enum"
                                                                                                            : "Chaîne de caractère"}
                                                                            </SelectItem>
                                                                        ))}
                                                                    </SelectContent>
                                                                </Select>
                                                            </div>
                                                            <div className="space-y-2">
                                                                <Label>Options</Label>
                                                                <div className="space-y-2">
                                                                    <div className="flex items-center space-x-2">
                                                                        <Checkbox
                                                                            id={`lang-field-${field.id}`}
                                                                            checked={field.isLangField || false}
                                                                            onCheckedChange={(checked) =>
                                                                                setValue(
                                                                                    "features",
                                                                                    features.map((f) =>
                                                                                        f.id === feature.id
                                                                                            ? {
                                                                                                ...f,
                                                                                                fields: f.fields.map((fld) =>
                                                                                                    fld.id === field.id
                                                                                                        ? { ...fld, isLangField: checked as boolean }
                                                                                                        : fld
                                                                                                ),
                                                                                            }
                                                                                            : f
                                                                                    )
                                                                                )
                                                                            }
                                                                        />
                                                                        <Label htmlFor={`lang-field-${field.id}`} className="text-sm">
                                                                            Champ de langue
                                                                        </Label>
                                                                    </div>
                                                                    {field.type === "text" && (
                                                                        <div className="flex items-center space-x-2">
                                                                            <Checkbox
                                                                                id={`rich-text-${field.id}`}
                                                                                checked={field.isRichText || false}
                                                                                onCheckedChange={(checked) =>
                                                                                    setValue(
                                                                                        "features",
                                                                                        features.map((f) =>
                                                                                            f.id === feature.id
                                                                                                ? {
                                                                                                    ...f,
                                                                                                    fields: f.fields.map((fld) =>
                                                                                                        fld.id === field.id
                                                                                                            ? { ...fld, isRichText: checked as boolean }
                                                                                                            : fld
                                                                                                    ),
                                                                                                }
                                                                                                : f
                                                                                        )
                                                                                    )
                                                                                }
                                                                            />
                                                                            <Label htmlFor={`rich-text-${field.id}`} className="text-sm">
                                                                                Champ enrichi (HTML)
                                                                            </Label>
                                                                        </div>
                                                                    )}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {field.type === "enum" && (
                                                            <div className="space-y-2">
                                                                <Label htmlFor={`field-enum-${field.id}`}>
                                                                    Valeurs (séparées par des virgules)
                                                                </Label>
                                                                <Input
                                                                    id={`field-enum-${field.id}`}
                                                                    value={field.enumValues || ""}
                                                                    onChange={(e) =>
                                                                        updateFieldEnumValues(
                                                                            feature.id,
                                                                            field.id,
                                                                            e.target.value
                                                                        )
                                                                    }
                                                                    placeholder="val1,val2,val3"
                                                                />
                                                            </div>
                                                        )}

                                                        <div className="flex justify-end">
                                                            <Button
                                                                type="button"
                                                                variant="destructive"
                                                                size="sm"
                                                                onClick={() =>
                                                                    removeFieldFromFeature(
                                                                        feature.id,
                                                                        field.id
                                                                    )
                                                                }
                                                            >
                                                                Supprimer
                                                            </Button>
                                                        </div>
                                                    </div>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                </AccordionContent>
                            </AccordionItem>
                        ))}
                    </Accordion>
                )}
            </CardContent>
        </Card>
    )
} 