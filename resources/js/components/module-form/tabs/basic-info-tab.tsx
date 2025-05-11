import { Control } from "react-hook-form"
import { ModuleFormValues } from "../schema"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from "@/components/ui/form"
import { Input } from "@/components/ui/input"

interface BasicInfoTabProps {
    control: Control<ModuleFormValues>
}

export function BasicInfoTab({ control }: BasicInfoTabProps) {
    return (
        <div className="grid gap-6">
            <div className="rounded-lg border border-border p-6 shadow-sm">
                <h2 className="text-xl font-semibold mb-4">Informations de base</h2>
                <div className="grid gap-6 sm:grid-cols-2">
                    <FormField
                        control={control}
                        name="moduleName"
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel>Nom du module</FormLabel>
                                <FormControl>
                                    <Input placeholder="monmodule" {...field} />
                                </FormControl>
                                <FormDescription>
                                    Utilisez uniquement des lettres, chiffres et underscores (_)
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />

                    <FormField
                        control={control}
                        name="authorName"
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel>Nom de l'auteur</FormLabel>
                                <FormControl>
                                    <Input placeholder="Votre nom ou société" {...field} />
                                </FormControl>
                                <FormDescription>
                                    L'auteur sera affiché dans les informations du module
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                </div>
            </div>
        </div>
    )
} 