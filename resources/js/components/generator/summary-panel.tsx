import { UseFormReturn } from "react-hook-form";
import {
    AlertTriangle,
    Box,
    Database,
    LayoutDashboard,
    Globe,
    TableProperties,
    Anchor,
    Puzzle,
    Play,
    Pencil,
} from "lucide-react";

import { cn } from "@/lib/utils";
import type { ModuleFormValues } from "@/components/generator/schema";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription,
    DialogFooter,
} from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";

type Section =
    | "module"
    | "entities"
    | "controllers"
    | "tables"
    | "hooks"
    | "features";

interface SummaryPanelProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    form: UseFormReturn<ModuleFormValues>;
    onGenerate: () => void;
    onNavigate: (section: Section) => void;
    loading: boolean;
}

interface SummarySectionProps {
    icon: React.ReactNode;
    title: string;
    count: number;
    children?: React.ReactNode;
    section: Section;
    onNavigate: (section: Section) => void;
}

function SummarySection({
    icon,
    title,
    count,
    children,
    section,
    onNavigate,
}: SummarySectionProps) {
    if (count === 0) return null;

    return (
        <div className="space-y-2">
            <button
                type="button"
                onClick={() => onNavigate(section)}
                className="flex w-full items-center gap-2 rounded-md px-2 py-1 text-left transition-colors hover:bg-zinc-800/50"
            >
                <span className="text-zinc-400">{icon}</span>
                <span className="text-sm font-medium text-foreground">
                    {title}
                </span>
                <span className="inline-flex h-5 min-w-5 items-center justify-center rounded-md bg-zinc-800 px-1.5 text-[11px] font-medium tabular-nums text-zinc-400">
                    {count}
                </span>
            </button>
            {children && (
                <div className="space-y-1 pl-8">{children}</div>
            )}
        </div>
    );
}

function SummaryItem({
    label,
    detail,
    badges,
}: {
    label: string;
    detail?: string;
    badges?: string[];
}) {
    return (
        <div className="flex items-center gap-2 text-sm">
            <span className="truncate text-zinc-300">{label}</span>
            {detail && (
                <span className="shrink-0 text-xs text-zinc-500">
                    {detail}
                </span>
            )}
            {badges &&
                badges.map((badge) => (
                    <span
                        key={badge}
                        className="shrink-0 rounded bg-zinc-700/50 px-1.5 py-0.5 text-[10px] font-medium leading-none text-zinc-400"
                    >
                        {badge}
                    </span>
                ))}
        </div>
    );
}

export function SummaryPanel({
    open,
    onOpenChange,
    form,
    onGenerate,
    onNavigate,
    loading,
}: SummaryPanelProps) {
    const values = form.getValues();
    const {
        moduleName,
        authorName,
        entities,
        adminControllers,
        frontControllers,
        tables,
        hooks,
        features,
    } = values;

    const hasWarning = !moduleName || !authorName;

    function handleNavigate(section: Section) {
        onOpenChange(false);
        onNavigate(section);
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-lg">
                <DialogHeader>
                    <DialogTitle className="flex items-center gap-2">
                        <Box className="h-5 w-5 text-violet-400" />
                        {moduleName || "Module sans nom"}
                    </DialogTitle>
                    <DialogDescription>
                        {authorName
                            ? `par ${authorName}`
                            : "Auteur non renseigné"}
                    </DialogDescription>
                </DialogHeader>

                {hasWarning && (
                    <div className="flex items-center gap-2 rounded-md border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-sm text-amber-400">
                        <AlertTriangle className="h-4 w-4 shrink-0" />
                        <span>
                            {!moduleName && !authorName
                                ? "Le nom du module et l'auteur sont requis."
                                : !moduleName
                                  ? "Le nom du module est requis."
                                  : "Le nom de l'auteur est requis."}
                        </span>
                    </div>
                )}

                <div className="max-h-[400px] space-y-3 overflow-y-auto">
                    <SummarySection
                        icon={<Database className="h-4 w-4" />}
                        title="Entités"
                        count={entities.length}
                        section="entities"
                        onNavigate={handleNavigate}
                    >
                        {entities.map((entity) => {
                            const badges: string[] = [];
                            if (entity.isMultilang) badges.push("multilang");
                            if (entity.hasMainImage) badges.push("image");
                            if (entity.isMultistore) badges.push("multistore");
                            return (
                                <SummaryItem
                                    key={entity.id}
                                    label={entity.name || "Sans nom"}
                                    detail={`${entity.fields.length} champ${entity.fields.length !== 1 ? "s" : ""}`}
                                    badges={badges.length > 0 ? badges : undefined}
                                />
                            );
                        })}
                    </SummarySection>

                    <SummarySection
                        icon={<LayoutDashboard className="h-4 w-4" />}
                        title="Admin Controllers"
                        count={adminControllers.length}
                        section="controllers"
                        onNavigate={handleNavigate}
                    >
                        {adminControllers.map((ctrl) => {
                            const entity = entities.find(
                                (e) => e.id === ctrl.entityId,
                            );
                            const detail = ctrl.isConfigController
                                ? "Configuration"
                                : ctrl.linkedToEntity && entity
                                  ? entity.name
                                  : undefined;
                            return (
                                <SummaryItem
                                    key={ctrl.id}
                                    label={ctrl.name || "Sans nom"}
                                    detail={detail}
                                />
                            );
                        })}
                    </SummarySection>

                    <SummarySection
                        icon={<Globe className="h-4 w-4" />}
                        title="Front Controllers"
                        count={frontControllers.length}
                        section="controllers"
                        onNavigate={handleNavigate}
                    >
                        {frontControllers.map((ctrl) => {
                            const entity = entities.find(
                                (e) => e.id === ctrl.entityId,
                            );
                            return (
                                <SummaryItem
                                    key={ctrl.id}
                                    label={ctrl.name || "Sans nom"}
                                    detail={
                                        ctrl.linkedToEntity && entity
                                            ? entity.name
                                            : undefined
                                    }
                                />
                            );
                        })}
                    </SummarySection>

                    <SummarySection
                        icon={<TableProperties className="h-4 w-4" />}
                        title="Tables"
                        count={tables.length}
                        section="tables"
                        onNavigate={handleNavigate}
                    >
                        {tables.map((table) => (
                            <SummaryItem
                                key={table.id}
                                label={table.name || "Sans nom"}
                                detail={`${table.fields.length} champ${table.fields.length !== 1 ? "s" : ""}`}
                            />
                        ))}
                    </SummarySection>

                    <SummarySection
                        icon={<Anchor className="h-4 w-4" />}
                        title="Hooks"
                        count={hooks.length}
                        section="hooks"
                        onNavigate={handleNavigate}
                    >
                        {hooks.map((hook) => (
                            <SummaryItem
                                key={hook.id}
                                label={hook.name || "Sans nom"}
                                badges={
                                    hook.isCustom ? ["custom"] : ["standard"]
                                }
                            />
                        ))}
                    </SummarySection>

                    <SummarySection
                        icon={<Puzzle className="h-4 w-4" />}
                        title="Features"
                        count={features.length}
                        section="features"
                        onNavigate={handleNavigate}
                    >
                        {features.map((feature) => (
                            <SummaryItem
                                key={feature.id}
                                label={feature.name || "Sans nom"}
                                detail={`${feature.pageType} - ${feature.fields.length} champ${feature.fields.length !== 1 ? "s" : ""}`}
                            />
                        ))}
                    </SummarySection>
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onClick={() => {
                            onOpenChange(false);
                            onNavigate("module");
                        }}
                        className="gap-1.5"
                    >
                        <Pencil className="h-3.5 w-3.5" />
                        Modifier
                    </Button>
                    <Button
                        type="button"
                        size="sm"
                        onClick={onGenerate}
                        disabled={loading || hasWarning}
                        className="gap-1.5 bg-violet-600 text-white hover:bg-violet-700"
                    >
                        <Play className="h-3.5 w-3.5" />
                        {loading ? "Génération..." : "Générer"}
                        {!loading && (
                            <kbd className="ml-1 rounded bg-violet-500/30 px-1 py-0.5 text-[10px] font-medium leading-none">
                                &#8984;&#8629;
                            </kbd>
                        )}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
