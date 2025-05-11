import { Control, UseFormSetValue } from "react-hook-form"
import { ModuleFormValues, Table } from "../schema"
import { v4 as uuidv4 } from "uuid"
import { PlusCircle, X } from "lucide-react"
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
import { TableFieldForm } from "../table-field-form"
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from "@/components/ui/accordion"

interface TablesTabProps {
    control: Control<ModuleFormValues>
    tables: Table[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function TablesTab({ control, tables, setValue }: TablesTabProps) {
    // Fonction pour ajouter une nouvelle table
    const addTable = () => {
        setValue("tables", [
            ...tables,
            {
                id: uuidv4(),
                name: "",
                fields: [],
            },
        ])
    }

    // Fonction pour supprimer une table
    const removeTable = (index: number) => {
        const updatedTables = [...tables]
        updatedTables.splice(index, 1)
        setValue("tables", updatedTables)
    }

    return (
        <div className="grid gap-6">
            <div className="flex justify-between items-center">
                <div>
                    <h2 className="text-xl font-semibold">Tables de Base de Données</h2>
                    <p className="text-sm text-muted-foreground">
                        Créez des tables personnalisées en plus des tables d'entités
                    </p>
                </div>
                <Button
                    type="button"
                    onClick={addTable}
                    className="flex items-center gap-1"
                >
                    <PlusCircle className="h-4 w-4" />
                    Ajouter une table
                </Button>
            </div>

            {tables.length === 0 ? (
                <div className="text-center p-12 border rounded-lg border-dashed">
                    <h3 className="text-lg font-medium mb-2">Aucune table ajoutée</h3>
                    <p className="text-muted-foreground mb-6">
                        Ajoutez des tables personnalisées pour votre module
                    </p>
                    <Button onClick={addTable} className="gap-1">
                        <PlusCircle className="h-4 w-4" />
                        Ajouter une table
                    </Button>
                </div>
            ) : (
                <Accordion type="multiple" className="space-y-4">
                    {tables.map((table, index) => (
                        <AccordionItem
                            key={table.id}
                            value={table.id}
                            className="border rounded-lg px-6"
                        >
                            <div className="flex items-center justify-between">
                                <AccordionTrigger className="py-4">
                                    <div className="flex flex-col items-start">
                                        <span className="text-lg font-medium">
                                            {table.name || "Nouvelle table"}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {table.fields.length} champ(s)
                                        </span>
                                    </div>
                                </AccordionTrigger>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    onClick={(e) => {
                                        e.stopPropagation()
                                        removeTable(index)
                                    }}
                                    className="h-8 w-8 mr-2 text-muted-foreground hover:text-destructive"
                                >
                                    <X className="h-4 w-4" />
                                </Button>
                            </div>
                            <AccordionContent className="pb-6 pt-2">
                                <div className="space-y-6">
                                    <FormField
                                        control={control}
                                        name={`tables.${index}.name`}
                                        render={({ field }) => (
                                            <FormItem>
                                                <FormLabel>Nom de la table</FormLabel>
                                                <FormControl>
                                                    <Input placeholder="ma_table" {...field} />
                                                </FormControl>
                                                <FormDescription>
                                                    Le préfixe de PrestaShop sera automatiquement ajouté
                                                </FormDescription>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />

                                    <div className="border-t pt-6">
                                        <TableFieldForm
                                            control={control}
                                            tableIndex={index}
                                            fields={table.fields}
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