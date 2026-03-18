import { Control } from 'react-hook-form';
import { ModuleFormValues } from '../schema';
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form';
import { Input } from '@/components/ui/input';
import { Box } from 'lucide-react';
import { cn } from '@/lib/utils';

interface ModulePanelProps {
    control: Control<ModuleFormValues>;
}

export function ModulePanel({ control }: ModulePanelProps) {
    return (
        <div className="mx-auto max-w-lg px-6 py-10">
            <div className="mb-8 flex items-center gap-3">
                <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-500/10">
                    <Box className="h-5 w-5 text-violet-400" />
                </div>
                <div>
                    <h2 className="text-lg font-semibold text-zinc-100">
                        Informations du module
                    </h2>
                    <p className="text-sm text-zinc-500">
                        Configurez les informations de base de votre module
                        PrestaShop
                    </p>
                </div>
            </div>

            <div className="space-y-6">
                <FormField
                    control={control}
                    name="moduleName"
                    render={({ field }) => (
                        <FormItem>
                            <FormLabel className="text-zinc-300">
                                Nom du module
                            </FormLabel>
                            <FormControl>
                                <Input
                                    placeholder="monmodule"
                                    {...field}
                                    className={cn(
                                        "border-zinc-700 bg-zinc-900/50 font-mono text-zinc-200 placeholder:text-zinc-600",
                                        field.value && !/^[a-z][a-z0-9_]*$/.test(field.value) && "border-red-500/50 focus-visible:ring-red-500/30"
                                    )}
                                />
                            </FormControl>
                            <FormDescription className="text-zinc-500">
                                Minuscules, chiffres et underscores uniquement
                                (ex: mon_module)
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
                            <FormLabel className="text-zinc-300">
                                Nom de l'auteur
                            </FormLabel>
                            <FormControl>
                                <Input
                                    placeholder="Votre nom ou société"
                                    {...field}
                                    className="border-zinc-700 bg-zinc-900/50 text-zinc-200 placeholder:text-zinc-600"
                                />
                            </FormControl>
                            <FormDescription className="text-zinc-500">
                                Affiché dans les informations du module
                            </FormDescription>
                            <FormMessage />
                        </FormItem>
                    )}
                />
            </div>
        </div>
    );
}
