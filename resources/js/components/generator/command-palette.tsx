import {
    Box,
    Database,
    Download,
    LayoutDashboard,
    Anchor,
    Puzzle,
    TableProperties,
    Plus,
    Play,
    Save,
    FileText,
    Upload,
} from "lucide-react";

import type { ModuleFormValues } from "@/components/generator/schema";
import {
    CommandDialog,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
    CommandSeparator,
    CommandShortcut,
} from "@/components/ui/command";

type Section =
    | "module"
    | "entities"
    | "controllers"
    | "tables"
    | "hooks"
    | "features";

interface CommandPaletteProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    onNavigate: (section: Section) => void;
    onAction: (action: string) => void;
    savedConfigs: Record<string, ModuleFormValues>;
    onLoadConfig: (config: ModuleFormValues) => void;
}

const navigationItems: {
    section: Section;
    label: string;
    icon: React.ReactNode;
    shortcut: string;
}[] = [
    { section: "module", label: "Module", icon: <Box className="h-4 w-4" />, shortcut: "1" },
    { section: "entities", label: "Entités", icon: <Database className="h-4 w-4" />, shortcut: "2" },
    { section: "controllers", label: "Controllers", icon: <LayoutDashboard className="h-4 w-4" />, shortcut: "3" },
    { section: "tables", label: "Tables", icon: <TableProperties className="h-4 w-4" />, shortcut: "4" },
    { section: "hooks", label: "Hooks", icon: <Anchor className="h-4 w-4" />, shortcut: "5" },
    { section: "features", label: "Features", icon: <Puzzle className="h-4 w-4" />, shortcut: "6" },
];

const creationItems: {
    label: string;
    action: string;
}[] = [
    { label: "Nouvelle entité", action: "add-entity" },
    { label: "Nouveau controller admin", action: "add-admin-controller" },
    { label: "Nouveau controller front", action: "add-front-controller" },
    { label: "Nouvelle table", action: "add-table" },
    { label: "Nouveau hook", action: "add-hook" },
    { label: "Nouvelle feature", action: "add-feature" },
];

export function CommandPalette({
    open,
    onOpenChange,
    onNavigate,
    onAction,
    savedConfigs,
    onLoadConfig,
}: CommandPaletteProps) {
    const configEntries = Object.entries(savedConfigs);

    return (
        <CommandDialog open={open} onOpenChange={onOpenChange}>
            <CommandInput placeholder="Rechercher une commande..." />
            <CommandList>
                <CommandEmpty>Aucun résultat trouvé.</CommandEmpty>

                <CommandGroup heading="Navigation">
                    {navigationItems.map((item) => (
                        <CommandItem
                            key={item.section}
                            onSelect={() => {
                                onNavigate(item.section);
                                onOpenChange(false);
                            }}
                        >
                            {item.icon}
                            <span>{item.label}</span>
                            <CommandShortcut>{item.shortcut}</CommandShortcut>
                        </CommandItem>
                    ))}
                </CommandGroup>

                <CommandSeparator />

                <CommandGroup heading="Création">
                    {creationItems.map((item) => (
                        <CommandItem
                            key={item.action}
                            onSelect={() => {
                                onAction(item.action);
                                onOpenChange(false);
                            }}
                        >
                            <Plus className="h-4 w-4" />
                            <span>{item.label}</span>
                        </CommandItem>
                    ))}
                </CommandGroup>

                <CommandSeparator />

                <CommandGroup heading="Actions">
                    <CommandItem
                        onSelect={() => {
                            onAction("generate");
                            onOpenChange(false);
                        }}
                    >
                        <Play className="h-4 w-4" />
                        <span>Générer module</span>
                        <CommandShortcut>&#8984;&#8629;</CommandShortcut>
                    </CommandItem>
                    <CommandItem
                        onSelect={() => {
                            onAction("save");
                            onOpenChange(false);
                        }}
                    >
                        <Save className="h-4 w-4" />
                        <span>Sauvegarder config</span>
                        <CommandShortcut>&#8984;S</CommandShortcut>
                    </CommandItem>
                    <CommandItem
                        onSelect={() => {
                            onAction("templates");
                            onOpenChange(false);
                        }}
                    >
                        <FileText className="h-4 w-4" />
                        <span>Charger un template</span>
                    </CommandItem>
                    <CommandItem
                        onSelect={() => {
                            onAction("export");
                            onOpenChange(false);
                        }}
                    >
                        <Download className="h-4 w-4" />
                        <span>Exporter config</span>
                    </CommandItem>
                    <CommandItem
                        onSelect={() => {
                            onAction("import");
                            onOpenChange(false);
                        }}
                    >
                        <Upload className="h-4 w-4" />
                        <span>Importer config</span>
                    </CommandItem>
                </CommandGroup>

                {configEntries.length > 0 && (
                    <>
                        <CommandSeparator />
                        <CommandGroup heading="Configurations sauvegardées">
                            {configEntries.map(([name, config]) => (
                                <CommandItem
                                    key={name}
                                    onSelect={() => {
                                        onLoadConfig(config);
                                        onOpenChange(false);
                                    }}
                                >
                                    <FileText className="h-4 w-4" />
                                    <span>{name}</span>
                                </CommandItem>
                            ))}
                        </CommandGroup>
                    </>
                )}
            </CommandList>
        </CommandDialog>
    );
}
