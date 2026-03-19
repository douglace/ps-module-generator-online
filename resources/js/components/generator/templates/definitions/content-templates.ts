import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

function buildBlogTemplate(): ModuleFormValues {
    const articleEntityId = uuidv4()
    const categoryEntityId = uuidv4()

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
                    {
                        id: uuidv4(),
                        name: "title",
                        type: "string",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "content",
                        type: "html",
                        isMultilang: true,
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
                    {
                        id: uuidv4(),
                        name: "name",
                        type: "string",
                        isMultilang: true,
                    },
                    {
                        id: uuidv4(),
                        name: "description",
                        type: "text",
                        isMultilang: true,
                    },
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
    }
}

function buildPortfolioTemplate(): ModuleFormValues {
    const projectEntityId = uuidv4()

    return {
        moduleName: "myportfolio",
        authorName: "Author",
        displayName: "My Portfolio",
        description: "A portfolio gallery module with project management",
        prestashopVersion: "9",
        entities: [
            {
                id: projectEntityId,
                name: "Project",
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
                        name: "client_name",
                        type: "string",
                        isMultilang: false,
                    },
                    {
                        id: uuidv4(),
                        name: "project_url",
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
                name: "AdminProjectController",
                linkedToEntity: true,
                entityId: projectEntityId,
                isConfigController: false,
                configFields: [],
            },
        ],
        frontControllers: [
            {
                id: uuidv4(),
                name: "PortfolioList",
                linkedToEntity: true,
                entityId: projectEntityId,
            },
        ],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "displayHome",
                isCustom: false,
                displayEntity: true,
                entityId: projectEntityId,
            },
        ],
        features: [],
    }
}

export const contentTemplates: Template[] = [
    {
        metadata: {
            id: "blog",
            name: "Blog / CMS",
            description:
                "Module blog complet avec articles et catégories multilingues, controllers admin et hook displayHome.",
            icon: "BookOpen",
            version: "both",
            category: "content",
            complexity: "moderate",
            tags: ["blog", "articles", "cms", "catégories", "multilang"],
            highlights: [
                "Entité Article (multilang: title, content)",
                "Entité Category (multilang: name, description)",
                "2 controllers admin liés aux entités",
                "Hook displayHome pour afficher les articles",
            ],
        },
        build: buildBlogTemplate,
    },
    {
        metadata: {
            id: "portfolio",
            name: "Portfolio / Galerie",
            description:
                "Module portfolio avec gestion de projets, images principales et tri par position.",
            icon: "Image",
            version: "both",
            category: "content",
            complexity: "moderate",
            tags: [
                "portfolio",
                "galerie",
                "projets",
                "images",
                "sort",
                "position",
            ],
            highlights: [
                "Entité Project avec image principale",
                "Tri par position (drag & drop)",
                "Controller admin + front controller",
                "Hook displayHome avec entité",
                "Champs multilang (title, description)",
            ],
        },
        build: buildPortfolioTemplate,
    },
]
