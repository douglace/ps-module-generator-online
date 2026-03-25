import { Control } from "react-hook-form"
import { FrontDisplay, ModuleFormValues, frontDisplayLayouts } from "./schema"
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
} from "@/components/ui/form"
import { Checkbox } from "@/components/ui/checkbox"
import { Input } from "@/components/ui/input"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import { Monitor, Layout, Component } from "lucide-react"

interface FrontDisplayConfigProps {
    control: Control<ModuleFormValues>
    entityIndex: number
    frontDisplay?: FrontDisplay
}

const layoutLabels: Record<string, string> = {
    list: "Liste",
    grid: "Grille",
    slider: "Slider",
}

export function FrontDisplayConfig({ control, entityIndex, frontDisplay }: FrontDisplayConfigProps) {
    return (
        <div className="space-y-4">
            <h3 className="text-lg font-medium flex items-center gap-2">
                <Monitor className="h-4 w-4" />
                Affichage front-office
            </h3>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                {/* Hook Display */}
                <div className="border rounded-lg p-4 space-y-3">
                    <FormField
                        control={control}
                        name={`entities.${entityIndex}.frontDisplay.hasHookDisplay`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value || false}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <div className="space-y-1 leading-none">
                                    <FormLabel className="flex items-center gap-1">
                                        <Layout className="h-3 w-3" />
                                        Hook Display
                                    </FormLabel>
                                    <FormDescription className="text-xs">
                                        Afficher dans un hook PS
                                    </FormDescription>
                                </div>
                            </FormItem>
                        )}
                    />

                    {frontDisplay?.hasHookDisplay && (
                        <div className="space-y-2 pl-6">
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.hookDisplayLayout`}
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel className="text-xs">Layout</FormLabel>
                                        <Select onValueChange={field.onChange} defaultValue={field.value || "list"}>
                                            <FormControl>
                                                <SelectTrigger className="h-8 text-sm">
                                                    <SelectValue />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                {frontDisplayLayouts.map((l) => (
                                                    <SelectItem key={l} value={l}>{layoutLabels[l]}</SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.hookDisplayLimit`}
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel className="text-xs">Nombre d'items</FormLabel>
                                        <FormControl>
                                            <Input type="number" className="h-8 text-sm" {...field} onChange={e => field.onChange(parseInt(e.target.value) || 5)} />
                                        </FormControl>
                                    </FormItem>
                                )}
                            />
                        </div>
                    )}
                </div>

                {/* Dedicated Page */}
                <div className="border rounded-lg p-4 space-y-3">
                    <FormField
                        control={control}
                        name={`entities.${entityIndex}.frontDisplay.hasDedicatedPage`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value || false}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <div className="space-y-1 leading-none">
                                    <FormLabel className="flex items-center gap-1">
                                        <Monitor className="h-3 w-3" />
                                        Page dédiée
                                    </FormLabel>
                                    <FormDescription className="text-xs">
                                        Page liste + détail
                                    </FormDescription>
                                </div>
                            </FormItem>
                        )}
                    />

                    {frontDisplay?.hasDedicatedPage && (
                        <div className="space-y-2 pl-6">
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.dedicatedPagePagination`}
                                render={({ field }) => (
                                    <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                        <FormControl>
                                            <Checkbox checked={field.value ?? true} onCheckedChange={field.onChange} />
                                        </FormControl>
                                        <FormLabel className="text-xs">Pagination</FormLabel>
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.dedicatedPageItemsPerPage`}
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel className="text-xs">Items par page</FormLabel>
                                        <FormControl>
                                            <Input type="number" className="h-8 text-sm" {...field} onChange={e => field.onChange(parseInt(e.target.value) || 12)} />
                                        </FormControl>
                                    </FormItem>
                                )}
                            />
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.hasSeoUrls`}
                                render={({ field }) => (
                                    <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                        <FormControl>
                                            <Checkbox checked={field.value || false} onCheckedChange={field.onChange} />
                                        </FormControl>
                                        <FormLabel className="text-xs">URLs SEO-friendly</FormLabel>
                                    </FormItem>
                                )}
                            />
                        </div>
                    )}
                </div>

                {/* Widget */}
                <div className="border rounded-lg p-4 space-y-3">
                    <FormField
                        control={control}
                        name={`entities.${entityIndex}.frontDisplay.hasWidget`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value || false}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <div className="space-y-1 leading-none">
                                    <FormLabel className="flex items-center gap-1">
                                        <Component className="h-3 w-3" />
                                        Widget PS
                                    </FormLabel>
                                    <FormDescription className="text-xs">
                                        Réutilisable dans tout hook
                                    </FormDescription>
                                </div>
                            </FormItem>
                        )}
                    />

                    {frontDisplay?.hasWidget && (
                        <div className="space-y-2 pl-6">
                            <FormField
                                control={control}
                                name={`entities.${entityIndex}.frontDisplay.widgetCacheTtl`}
                                render={({ field }) => (
                                    <FormItem>
                                        <FormLabel className="text-xs">Cache TTL (sec)</FormLabel>
                                        <FormControl>
                                            <Input type="number" className="h-8 text-sm" {...field} onChange={e => field.onChange(parseInt(e.target.value) || 3600)} />
                                        </FormControl>
                                    </FormItem>
                                )}
                            />
                        </div>
                    )}
                </div>
            </div>
        </div>
    )
}
