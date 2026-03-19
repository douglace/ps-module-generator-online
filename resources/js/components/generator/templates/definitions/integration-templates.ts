import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

function buildHooksCollectionTemplate(): ModuleFormValues {
    return {
        moduleName: "myhooks",
        authorName: "Author",
        displayName: "My Hooks Collection",
        description:
            "Module demonstrating multiple display and action hooks patterns",
        prestashopVersion: "9",
        entities: [],
        adminControllers: [],
        frontControllers: [],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "displayHeader",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "displayFooter",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "displayProductAdditionalInfo",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "actionCart",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "actionCustomer",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [],
    }
}

function buildWidgetTemplate(): ModuleFormValues {
    const bannerEntityId = uuidv4()

    return {
        moduleName: "mywidget",
        authorName: "Author",
        displayName: "My Widget",
        description:
            "A simple frontend widget module with entity display on homepage",
        prestashopVersion: "9",
        entities: [
            {
                id: bannerEntityId,
                name: "Banner",
                isMultilang: true,
                isMultistore: false,
                hasMainImage: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "title",
                        type: "string",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "link_url",
                        type: "string",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "active",
                        type: "boolean",
                        isMultilang: false,
                    },
                ],
            },
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminBannerController",
                linkedToEntity: true,
                entityId: bannerEntityId,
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
                entityId: bannerEntityId,
            },
        ],
        features: [],
    }
}

function buildApiFirstTemplate(): ModuleFormValues {
    const productReviewId = uuidv4()
    const reviewCategoryId = uuidv4()

    return {
        moduleName: "myapi",
        authorName: "Author",
        displayName: "My API Module",
        description:
            "API-first module exposing entities via API Platform (PrestaShop 9 only)",
        prestashopVersion: "9",
        entities: [
            {
                id: productReviewId,
                name: "ProductReview",
                isMultilang: false,
                isMultistore: false,
                exposeApi: true,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "product_id",
                        type: "integer",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "customer_name",
                        type: "string",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "rating",
                        type: "integer",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "comment",
                        type: "text",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "approved",
                        type: "boolean",
                        isMultilang: false,
                    },
                ],
            },
            {
                id: reviewCategoryId,
                name: "ReviewCategory",
                isMultilang: true,
                isMultistore: false,
                exposeApi: true,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "name",
                        type: "string",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "slug",
                        type: "string",
                        isMultilang: false,
                    },
                ],
            },
        ],
        adminControllers: [],
        frontControllers: [],
        tables: [],
        hooks: [],
        features: [],
    }
}

export const integrationTemplates: Template[] = [
    {
        metadata: {
            id: "hooks-collection",
            name: "Collection de Hooks",
            description:
                "Démontre 6+ hooks display et action sans entité. Parfait pour apprendre les patterns hooks PrestaShop.",
            icon: "Anchor",
            version: "both",
            category: "integration",
            complexity: "moderate",
            tags: [
                "hooks",
                "display",
                "action",
                "patterns",
                "intégration",
            ],
            highlights: [
                "Hook displayHome (page d'accueil)",
                "Hook displayHeader (en-tête)",
                "Hook displayFooter (pied de page)",
                "Hook displayProductAdditionalInfo",
                "Hook actionCart (panier)",
                "Hook actionCustomer (client)",
            ],
        },
        build: buildHooksCollectionTemplate,
    },
    {
        metadata: {
            id: "widget",
            name: "Widget Frontend",
            description:
                "Widget simple avec une entité Banner et affichage sur la page d'accueil via hook.",
            icon: "LayoutDashboard",
            version: "both",
            category: "integration",
            complexity: "simple",
            tags: [
                "widget",
                "frontend",
                "banner",
                "homepage",
                "affichage",
            ],
            highlights: [
                "Entité Banner (multilang, image principale)",
                "Controller admin pour gérer les bannières",
                "Hook displayHome avec affichage d'entité",
                "Champs: title, link_url, active",
            ],
        },
        build: buildWidgetTemplate,
    },
    {
        metadata: {
            id: "api-first",
            name: "API-First",
            description:
                "Module V9 uniquement. 2 entités exposées via API Platform avec tous les CRUD flags. Zéro admin controller.",
            icon: "Globe",
            version: "9",
            category: "integration",
            complexity: "moderate",
            tags: [
                "api",
                "rest",
                "api platform",
                "crud",
                "v9",
                "headless",
            ],
            highlights: [
                "Entité ProductReview (API CRUD complet)",
                "Entité ReviewCategory (multilang + API)",
                "exposeApi activé sur toutes les entités",
                "Zéro admin controller — 100% API",
                "PrestaShop 9 uniquement (API Platform)",
            ],
        },
        build: buildApiFirstTemplate,
    },
]
