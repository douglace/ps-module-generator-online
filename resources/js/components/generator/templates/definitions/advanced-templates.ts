import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

function buildMultiEntityTemplate(): ModuleFormValues {
    const eventEntityId = uuidv4()
    const speakerEntityId = uuidv4()
    const venueEntityId = uuidv4()

    return {
        moduleName: "myevents",
        authorName: "Author",
        displayName: "My Events Manager",
        description:
            "Complete event management module with speakers, venues, and front display",
        prestashopVersion: "9",
        entities: [
            {
                id: eventEntityId,
                name: "Event",
                isMultilang: true,
                isMultistore: false,
                hasMainImage: true,
                hasSortPosition: true,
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
                        name: "description",
                        type: "html",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "event_date",
                        type: "date",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "max_attendees",
                        type: "integer",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "price",
                        type: "decimal",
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
            {
                id: speakerEntityId,
                name: "Speaker",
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
                        name: "name",
                        type: "string",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "bio",
                        type: "html",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "email",
                        type: "string",
                        isMultilang: false,
                    },
                ],
            },
            {
                id: venueEntityId,
                name: "Venue",
                isMultilang: true,
                isMultistore: false,
                exposeApi: false,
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
                        name: "address",
                        type: "text",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "capacity",
                        type: "integer",
                        isMultilang: false,
                    },
                ],
            },
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminEventController",
                linkedToEntity: true,
                entityId: eventEntityId,
                isConfigController: false,
                configFields: [],
            },
            {
                id: uuidv4(),
                name: "AdminSpeakerController",
                linkedToEntity: true,
                entityId: speakerEntityId,
                isConfigController: false,
                configFields: [],
            },
            {
                id: uuidv4(),
                name: "AdminVenueController",
                linkedToEntity: true,
                entityId: venueEntityId,
                isConfigController: false,
                configFields: [],
            },
        ],
        frontControllers: [
            {
                id: uuidv4(),
                name: "EventList",
                linkedToEntity: true,
                entityId: eventEntityId,
            },
            {
                id: uuidv4(),
                name: "EventDetail",
                linkedToEntity: true,
                entityId: eventEntityId,
            },
        ],
        tables: [
            {
                id: uuidv4(),
                name: "event_speaker",
                fields: [
                    {
                        id: uuidv4(),
                        name: "event_id",
                        type: "integer",
                    },
                    {
                        id: uuidv4(),
                        name: "speaker_id",
                        type: "integer",
                    },
                ],
            },
        ],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: true,
                entityId: eventEntityId,
            },
            {
                id: uuidv4(),
                name: "displayHeader",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [],
    }
}

function buildMultilangMultistoreTemplate(): ModuleFormValues {
    const faqEntityId = uuidv4()

    return {
        moduleName: "mymultilang",
        authorName: "Author",
        displayName: "My Multilang Module",
        description:
            "Module with multilang and multistore entity to validate lang/shop scaffolding",
        prestashopVersion: "9",
        entities: [
            {
                id: faqEntityId,
                name: "Faq",
                isMultilang: true,
                isMultistore: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "question",
                        type: "string",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "answer",
                        type: "html",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "sort_order",
                        type: "integer",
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
                name: "AdminFaqController",
                linkedToEntity: true,
                entityId: faqEntityId,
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
                entityId: faqEntityId,
            },
        ],
        features: [],
    }
}

function buildFullModuleTemplate(): ModuleFormValues {
    const productEntityId = uuidv4()
    const reviewEntityId = uuidv4()

    return {
        moduleName: "myfullmodule",
        authorName: "Author",
        displayName: "My Full Module",
        description:
            "Complete module demonstrating all features: entities, multilang, multistore, API, images, controllers, hooks, tables, and product features",
        prestashopVersion: "9",
        entities: [
            {
                id: productEntityId,
                name: "Showcase",
                isMultilang: true,
                isMultistore: true,
                hasMainImage: true,
                hasSortPosition: true,
                exposeApi: true,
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
                        name: "description",
                        type: "html",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "price",
                        type: "decimal",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "status",
                        type: "enum",
                        isMultilang: false,
                        enumValues: "draft,published,archived",
                    },
                    {
                        id: uuidv4(),
                        name: "active",
                        type: "boolean",
                        isMultilang: false,
                    },
                ],
            },
            {
                id: reviewEntityId,
                name: "Review",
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
                        name: "author_name",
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
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminShowcaseController",
                linkedToEntity: true,
                entityId: productEntityId,
                isConfigController: false,
                configFields: [],
            },
            {
                id: uuidv4(),
                name: "AdminFullConfigController",
                linkedToEntity: false,
                isConfigController: true,
                configFields: [
                    {
                        id: uuidv4(),
                        name: "site_title",
                        type: "string",
                        isMultilang: true,
                        isMultistore: true,
                    },
                    {
                        id: uuidv4(),
                        name: "items_per_page",
                        type: "integer",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "enable_reviews",
                        type: "boolean",
                        isMultilang: false,
                        isMultistore: true,
                    },
                ],
            },
        ],
        frontControllers: [
            {
                id: uuidv4(),
                name: "ShowcaseList",
                linkedToEntity: true,
                entityId: productEntityId,
            },
            {
                id: uuidv4(),
                name: "ShowcaseDetail",
                linkedToEntity: true,
                entityId: productEntityId,
            },
        ],
        tables: [
            {
                id: uuidv4(),
                name: "showcase_stats",
                fields: [
                    {
                        id: uuidv4(),
                        name: "showcase_id",
                        type: "integer",
                    },
                    {
                        id: uuidv4(),
                        name: "view_count",
                        type: "integer",
                    },
                    {
                        id: uuidv4(),
                        name: "last_viewed",
                        type: "date",
                    },
                ],
            },
        ],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: true,
                entityId: productEntityId,
            },
            {
                id: uuidv4(),
                name: "displayHeader",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "actionProduct",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "actionCart",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [
            {
                id: uuidv4(),
                name: "ShowcaseProductInfo",
                pageType: "product",
                isMultistore: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "showcase_label",
                        type: "string",
                        isLangField: true,
                    },
                    {
                        id: uuidv4(),
                        name: "showcase_priority",
                        type: "integer",
                    },
                ],
            },
        ],
    }
}

export const advancedTemplates: Template[] = [
    {
        metadata: {
            id: "multi-entity",
            name: "Multi-Entity CRUD",
            description:
                "Module complet avec 3 entités (Event, Speaker, Venue), table pivot, controllers admin et front, hooks.",
            icon: "Layers",
            version: "both",
            category: "advanced",
            complexity: "complex",
            tags: [
                "multi-entity",
                "crud",
                "events",
                "pivot",
                "relations",
                "complex",
            ],
            highlights: [
                "3 entités : Event, Speaker, Venue",
                "Table pivot event_speaker",
                "3 controllers admin liés",
                "2 front controllers (liste + détail)",
                "Hooks displayHome + displayHeader",
                "Images principales + tri par position",
            ],
        },
        build: buildMultiEntityTemplate,
    },
    {
        metadata: {
            id: "multilang-multistore",
            name: "Multilang + Multistore",
            description:
                "Entité FAQ avec isMultilang + isMultistore et champs multilang pour valider le scaffolding lang/shop.",
            icon: "Languages",
            version: "both",
            category: "advanced",
            complexity: "moderate",
            tags: [
                "multilang",
                "multistore",
                "lang",
                "shop",
                "faq",
                "i18n",
            ],
            highlights: [
                "Entité Faq (multilang + multistore)",
                "Champs multilang : question, answer (HTML)",
                "Controller admin lié",
                "Hook displayHome avec affichage",
                "Valide le scaffolding lang/shop tables",
            ],
        },
        build: buildMultilangMultistoreTemplate,
    },
    {
        metadata: {
            id: "full-module",
            name: "Module Complet",
            description:
                "Tout activé : entités (multilang+multistore+image+sort+API), config, admin+front, table custom, hooks, features produit.",
            icon: "Sparkles",
            version: "9",
            category: "advanced",
            complexity: "complex",
            tags: [
                "complet",
                "full",
                "all-features",
                "showcase",
                "api",
                "v9",
            ],
            highlights: [
                "Entité Showcase (multilang+multistore+image+sort+API)",
                "Entité Review (API CRUD)",
                "Controller config (multilang+multistore)",
                "2 front controllers (liste + détail)",
                "Table custom showcase_stats",
                "4 hooks (display + action)",
                "Feature produit ShowcaseProductInfo",
            ],
        },
        build: buildFullModuleTemplate,
    },
]
