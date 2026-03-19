import { v4 as uuidv4 } from "uuid";
import { BookOpen, ShoppingCart, Briefcase, FileQuestion } from "lucide-react";

import { cn } from "@/lib/utils";
import type { ModuleFormValues } from "@/components/generator/schema";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription,
} from "@/components/ui/dialog";

interface TemplatePickerProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    onSelect: (template: ModuleFormValues) => void;
}

interface TemplateDefinition {
    name: string;
    description: string;
    icon: React.ReactNode;
    build: () => ModuleFormValues;
}

function buildBlogTemplate(): ModuleFormValues {
    const articleEntityId = uuidv4();
    const categoryEntityId = uuidv4();

    return {
        moduleName: "myblog",
        authorName: "Author",
        displayName: "My Blog",
        description: "A blog module with articles and categories",
        prestashopVersion: "9",
        entities: [
            {
                id: articleEntityId,
                name: "Article",
                isMultilang: true,
                isMultistore: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "content", type: "html", isMultilang: true },
                    { id: uuidv4(), name: "active", type: "boolean", isMultilang: false },
                ],
            },
            {
                id: categoryEntityId,
                name: "Category",
                isMultilang: true,
                isMultistore: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "name", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "description", type: "text", isMultilang: true },
                ],
            },
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminArticleController",
                linkedToEntity: true,
                entityId: articleEntityId,
                isConfigController: false,
                configFields: [],
            },
            {
                id: uuidv4(),
                name: "AdminCategoryController",
                linkedToEntity: true,
                entityId: categoryEntityId,
                isConfigController: false,
                configFields: [],
            },
        ],
        frontControllers: [],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: true,
                entityId: articleEntityId,
            },
        ],
        features: [],
    };
}

function buildEcommerceTemplate(): ModuleFormValues {
    return {
        moduleName: "myproductextension",
        authorName: "Author",
        displayName: "My Product Extension",
        description: "Product extension module with custom features",
        prestashopVersion: "9",
        entities: [],
        adminControllers: [],
        frontControllers: [],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "actionProduct",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [
            {
                id: uuidv4(),
                name: "ProductExtra",
                pageType: "product",
                isMultistore: false,
                fields: [
                    { id: uuidv4(), name: "extra_info", type: "string" },
                    { id: uuidv4(), name: "extra_description", type: "text", isLangField: true },
                ],
            },
        ],
    };
}

function buildServiceTemplate(): ModuleFormValues {
    const serviceEntityId = uuidv4();

    return {
        moduleName: "myservices",
        authorName: "Author",
        displayName: "My Services",
        description: "Service management module with front controller",
        prestashopVersion: "9",
        entities: [
            {
                id: serviceEntityId,
                name: "Service",
                isMultilang: true,
                isMultistore: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "description", type: "html", isMultilang: true },
                    { id: uuidv4(), name: "price", type: "decimal", isMultilang: false },
                    { id: uuidv4(), name: "active", type: "boolean", isMultilang: false },
                ],
            },
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminServiceController",
                linkedToEntity: true,
                entityId: serviceEntityId,
                isConfigController: false,
                configFields: [],
            },
        ],
        frontControllers: [
            {
                id: uuidv4(),
                name: "ServiceList",
                linkedToEntity: true,
                entityId: serviceEntityId,
            },
        ],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: true,
                entityId: serviceEntityId,
            },
        ],
        features: [],
    };
}

function buildEmptyTemplate(): ModuleFormValues {
    return {
        moduleName: "mymodule",
        authorName: "Author",
        displayName: "My Module",
        description: "A minimal PrestaShop module",
        prestashopVersion: "9",
        entities: [],
        adminControllers: [],
        frontControllers: [],
        tables: [],
        hooks: [],
        features: [],
    };
}

const templates: TemplateDefinition[] = [
    {
        name: "Blog",
        description: "Module blog avec articles et catégories",
        icon: <BookOpen className="h-8 w-8" />,
        build: buildBlogTemplate,
    },
    {
        name: "E-commerce",
        description: "Extension de produit avec feature personnalisée",
        icon: <ShoppingCart className="h-8 w-8" />,
        build: buildEcommerceTemplate,
    },
    {
        name: "Service",
        description: "Module de services avec front controller",
        icon: <Briefcase className="h-8 w-8" />,
        build: buildServiceTemplate,
    },
    {
        name: "Vide",
        description: "Module minimal, configuration de base uniquement",
        icon: <FileQuestion className="h-8 w-8" />,
        build: buildEmptyTemplate,
    },
];

export function TemplatePicker({
    open,
    onOpenChange,
    onSelect,
}: TemplatePickerProps) {
    function handleSelect(template: TemplateDefinition) {
        onSelect(template.build());
        onOpenChange(false);
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Choisir un template</DialogTitle>
                    <DialogDescription>
                        Sélectionnez un template pour pré-remplir la configuration du module.
                    </DialogDescription>
                </DialogHeader>

                <div className="grid grid-cols-2 gap-3">
                    {templates.map((template) => (
                        <button
                            key={template.name}
                            type="button"
                            onClick={() => handleSelect(template)}
                            className={cn(
                                "flex flex-col items-center gap-3 rounded-lg border border-border p-6 text-center transition-colors",
                                "hover:border-violet-500/50 hover:bg-violet-500/5",
                                "focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2 focus-visible:ring-offset-background",
                            )}
                        >
                            <div className="text-zinc-400">
                                {template.icon}
                            </div>
                            <div>
                                <h3 className="text-sm font-semibold text-foreground">
                                    {template.name}
                                </h3>
                                <p className="mt-1 text-xs text-muted-foreground">
                                    {template.description}
                                </p>
                            </div>
                        </button>
                    ))}
                </div>
            </DialogContent>
        </Dialog>
    );
}
