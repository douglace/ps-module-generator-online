import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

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
    }
}

function buildConfigTemplate(): ModuleFormValues {
    return {
        moduleName: "myconfigmodule",
        authorName: "Author",
        displayName: "My Config Module",
        description: "A PrestaShop module with admin configuration page",
        prestashopVersion: "9",
        entities: [],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminConfigController",
                linkedToEntity: false,
                isConfigController: true,
                configFields: [
                    {
                        id: uuidv4(),
                        name: "api_key",
                        type: "string",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "enabled",
                        type: "boolean",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "logo",
                        type: "image",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "display_mode",
                        type: "enum",
                        isMultilang: false,
                        isMultistore: false,
                        enumValues: "grid,list,carousel",
                    },
                ],
            },
        ],
        frontControllers: [],
        tables: [],
        hooks: [],
        features: [],
    }
}

export const starterTemplates: Template[] = [
    {
        metadata: {
            id: "empty",
            name: "Module Vide",
            description:
                "Shell minimal sans entités ni hooks. Point de départ pour un module custom.",
            icon: "FileQuestion",
            version: "both",
            category: "starter",
            complexity: "simple",
            tags: ["minimal", "base", "vide", "empty"],
            highlights: [
                "Structure de base du module",
                "Fichier principal PHP",
                "composer.json pré-configuré",
                "README.md généré",
            ],
        },
        build: buildEmptyTemplate,
    },
    {
        metadata: {
            id: "config",
            name: "Module Config",
            description:
                "Page d'administration de configuration avec champs string, boolean, image et enum.",
            icon: "Settings",
            version: "both",
            category: "starter",
            complexity: "simple",
            tags: ["configuration", "admin", "settings", "paramètres"],
            highlights: [
                "Controller admin de configuration",
                "Champ texte (API key)",
                "Champ booléen (enabled)",
                "Champ image (logo)",
                "Champ enum (mode d'affichage)",
            ],
        },
        build: buildConfigTemplate,
    },
]
