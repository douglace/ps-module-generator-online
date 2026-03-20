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
import { Textarea } from "@/components/ui/textarea"
import { Switch } from "@/components/ui/switch"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"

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

                <div className="grid gap-6 sm:grid-cols-2 mt-6">
                    <FormField
                        control={control}
                        name="displayName"
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel>Nom d'affichage</FormLabel>
                                <FormControl>
                                    <Input placeholder="Mon Super Module" {...field} />
                                </FormControl>
                                <FormDescription>
                                    Le nom qui sera affiché dans le back-office PrestaShop
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />

                    <FormField
                        control={control}
                        name="prestashopVersion"
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel>Version PrestaShop</FormLabel>
                                <Select onValueChange={field.onChange} defaultValue={field.value}>
                                    <FormControl>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Sélectionner la version" />
                                        </SelectTrigger>
                                    </FormControl>
                                    <SelectContent>
                                        <SelectItem value="8">PrestaShop 8.x</SelectItem>
                                        <SelectItem value="9">PrestaShop 9.x</SelectItem>
                                    </SelectContent>
                                </Select>
                                <FormDescription>
                                    PS 9 utilise Symfony 6.4, PHP 8 attributes et API Platform
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                </div>

                <div className="mt-6">
                    <FormField
                        control={control}
                        name="description"
                        render={({ field }) => (
                            <FormItem>
                                <FormLabel>Description du module</FormLabel>
                                <FormControl>
                                    <Textarea
                                        placeholder="Ce module permet de..."
                                        className="resize-none"
                                        rows={3}
                                        {...field}
                                    />
                                </FormControl>
                                <FormDescription>
                                    La description affichée dans le gestionnaire de modules
                                </FormDescription>
                                <FormMessage />
                            </FormItem>
                        )}
                    />
                </div>

                <div className="mt-6">
                    <FormField
                        control={control}
                        name="hasWelcomePage"
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-center justify-between rounded-lg border p-4">
                                <div className="space-y-0.5">
                                    <FormLabel className="text-base">
                                        Page de bienvenue
                                    </FormLabel>
                                    <FormDescription>
                                        Afficher une page de bienvenue premium quand le module n'a pas de page de configuration
                                    </FormDescription>
                                </div>
                                <FormControl>
                                    <Switch
                                        checked={field.value}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                            </FormItem>
                        )}
                    />
                </div>
            </div>
        </div>
    )
} 