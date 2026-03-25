import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

function buildFaqTemplate(): ModuleFormValues {
    const categoryEntityId = uuidv4()

    return {
        moduleName: "myfaq",
        authorName: "Author",
        displayName: "My FAQ",
        description: "FAQ module with repeater fields for questions and answers per category",
        prestashopVersion: "9",
        hasWelcomePage: true,
        entities: [
            {
                id: categoryEntityId,
                name: "FaqCategory",
                isMultilang: true,
                isMultistore: false,
                hasSortPosition: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "active", type: "boolean", isMultilang: false },
                    {
                        id: uuidv4(),
                        name: "questions",
                        type: "repeater",
                        repeaterMode: "sub_entity",
                        repeaterFields: [
                            { id: uuidv4(), name: "question", type: "string", isMultilang: true },
                            { id: uuidv4(), name: "answer", type: "text", isMultilang: true },
                            { id: uuidv4(), name: "is_featured", type: "boolean" },
                        ],
                    },
                ],
                relations: [],
            },
        ],
        adminControllers: [
            { id: uuidv4(), name: "AdminFaqCategoryController", linkedToEntity: true, entityId: categoryEntityId, isConfigController: false, configFields: [] },
        ],
        frontControllers: [
            { id: uuidv4(), name: "FaqPage", linkedToEntity: true, entityId: categoryEntityId },
        ],
        tables: [],
        hooks: [
            { id: uuidv4(), name: "displayFooter", isCustom: false, displayEntity: true, entityId: categoryEntityId },
        ],
        features: [],
        ajaxEndpoints: [],
        emailTemplates: [],
        cronJobs: [],
        consoleCommands: [],
        dashboardWidgets: [],
    }
}

function buildGalleryTemplate(): ModuleFormValues {
    const albumEntityId = uuidv4()

    return {
        moduleName: "mygallery",
        authorName: "Author",
        displayName: "My Gallery",
        description: "Photo gallery module with multi-image albums, legends and front display",
        prestashopVersion: "9",
        hasWelcomePage: true,
        entities: [
            {
                id: albumEntityId,
                name: "Album",
                isMultilang: true,
                isMultistore: false,
                hasMainImage: true,
                hasImageGallery: true,
                galleryHasLegend: true,
                hasSortPosition: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "description", type: "html", isMultilang: true },
                    { id: uuidv4(), name: "active", type: "boolean", isMultilang: false },
                ],
                relations: [],
                frontDisplay: {
                    hasHookDisplay: true,
                    hookDisplayLayout: "grid",
                    hookDisplayLimit: 6,
                    hookDisplayShowImage: true,
                    hasDedicatedPage: true,
                    dedicatedPagePagination: true,
                    dedicatedPageItemsPerPage: 12,
                    hasWidget: true,
                    widgetCacheTtl: 3600,
                    hasSeoUrls: true,
                },
            },
        ],
        adminControllers: [
            { id: uuidv4(), name: "AdminAlbumController", linkedToEntity: true, entityId: albumEntityId, isConfigController: false, configFields: [] },
        ],
        frontControllers: [
            { id: uuidv4(), name: "AlbumList", linkedToEntity: true, entityId: albumEntityId },
            { id: uuidv4(), name: "AlbumDetail", linkedToEntity: true, entityId: albumEntityId },
        ],
        tables: [],
        hooks: [
            { id: uuidv4(), name: "displayHome", isCustom: false, displayEntity: true, entityId: albumEntityId },
        ],
        features: [],
        ajaxEndpoints: [],
        emailTemplates: [],
        cronJobs: [],
        consoleCommands: [],
        dashboardWidgets: [],
    }
}

function buildB2bTemplate(): ModuleFormValues {
    const quotationEntityId = uuidv4()
    const companyEntityId = uuidv4()

    return {
        moduleName: "myb2b",
        authorName: "Author",
        displayName: "My B2B",
        description: "B2B module with quotations, company profiles, repeater line items and customer features",
        prestashopVersion: "9",
        hasWelcomePage: true,
        entities: [
            {
                id: quotationEntityId,
                name: "Quotation",
                isMultilang: false,
                isMultistore: true,
                exposeApi: true,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "reference", type: "string" },
                    { id: uuidv4(), name: "total_amount", type: "decimal" },
                    { id: uuidv4(), name: "status", type: "enum", enumValues: "draft,sent,accepted,rejected" },
                    { id: uuidv4(), name: "valid_until", type: "date" },
                    {
                        id: uuidv4(),
                        name: "lines",
                        type: "repeater",
                        repeaterMode: "sub_entity",
                        repeaterFields: [
                            { id: uuidv4(), name: "product_name", type: "string" },
                            { id: uuidv4(), name: "quantity", type: "integer" },
                            { id: uuidv4(), name: "unit_price", type: "decimal" },
                        ],
                    },
                ],
                relations: [
                    { id: uuidv4(), targetEntity: "Company", type: "many_to_one", fieldName: "company" },
                ],
            },
            {
                id: companyEntityId,
                name: "Company",
                isMultilang: false,
                isMultistore: false,
                hasMainImage: true,
                hasImportExport: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "company_name", type: "string" },
                    { id: uuidv4(), name: "siret", type: "string" },
                    { id: uuidv4(), name: "payment_terms", type: "enum", enumValues: "immediate,net30,net60,net90" },
                    { id: uuidv4(), name: "approved", type: "boolean" },
                    {
                        id: uuidv4(),
                        name: "contacts",
                        type: "repeater",
                        repeaterMode: "json",
                        repeaterFields: [
                            { id: uuidv4(), name: "name", type: "string" },
                            { id: uuidv4(), name: "email", type: "string" },
                        ],
                    },
                ],
                relations: [],
            },
        ],
        adminControllers: [
            { id: uuidv4(), name: "AdminQuotationController", linkedToEntity: true, entityId: quotationEntityId, isConfigController: false, configFields: [] },
            { id: uuidv4(), name: "AdminCompanyController", linkedToEntity: true, entityId: companyEntityId, isConfigController: false, configFields: [] },
        ],
        frontControllers: [],
        tables: [],
        hooks: [
            { id: uuidv4(), name: "displayCustomerAccount", isCustom: false, displayEntity: false },
        ],
        features: [
            {
                id: uuidv4(),
                name: "CustomerB2B",
                pageType: "customer",
                isMultistore: false,
                fields: [
                    { id: uuidv4(), name: "company_id", type: "integer" },
                    { id: uuidv4(), name: "is_b2b_account", type: "boolean" },
                ],
            },
        ],
        ajaxEndpoints: [],
        emailTemplates: [
            {
                id: uuidv4(),
                name: "quotation_sent",
                subject: "Votre devis {reference}",
                variables: [
                    { name: "reference" },
                    { name: "company_name" },
                    { name: "total_amount" },
                ],
            },
        ],
        cronJobs: [],
        consoleCommands: [],
        dashboardWidgets: [
            { id: uuidv4(), name: "PendingQuotations", type: "counter", linkedEntity: quotationEntityId },
        ],
    }
}

function buildBookingTemplate(): ModuleFormValues {
    const serviceEntityId = uuidv4()
    const reservationEntityId = uuidv4()

    return {
        moduleName: "mybooking",
        authorName: "Author",
        displayName: "My Booking",
        description: "Booking module with services, reservations, time slots, email notifications and cron reminders",
        prestashopVersion: "9",
        hasWelcomePage: true,
        entities: [
            {
                id: serviceEntityId,
                name: "Service",
                isMultilang: true,
                isMultistore: true,
                hasMainImage: true,
                hasSortPosition: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "description", type: "html", isMultilang: true },
                    { id: uuidv4(), name: "duration_minutes", type: "integer" },
                    { id: uuidv4(), name: "price", type: "decimal" },
                    { id: uuidv4(), name: "active", type: "boolean" },
                    {
                        id: uuidv4(),
                        name: "time_slots",
                        type: "repeater",
                        repeaterMode: "json",
                        repeaterFields: [
                            { id: uuidv4(), name: "day", type: "string" },
                            { id: uuidv4(), name: "start_time", type: "string" },
                            { id: uuidv4(), name: "end_time", type: "string" },
                        ],
                    },
                ],
                relations: [],
                frontDisplay: {
                    hasDedicatedPage: true,
                    dedicatedPagePagination: true,
                    dedicatedPageItemsPerPage: 9,
                    hasWidget: true,
                    widgetCacheTtl: 600,
                },
            },
            {
                id: reservationEntityId,
                name: "Reservation",
                isMultilang: false,
                isMultistore: true,
                hasImportExport: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "customer_name", type: "string" },
                    { id: uuidv4(), name: "customer_email", type: "string" },
                    { id: uuidv4(), name: "reservation_date", type: "date" },
                    { id: uuidv4(), name: "status", type: "enum", enumValues: "pending,confirmed,cancelled,completed" },
                ],
                relations: [
                    { id: uuidv4(), targetEntity: "Service", type: "many_to_one", fieldName: "service" },
                ],
            },
        ],
        adminControllers: [
            { id: uuidv4(), name: "AdminServiceController", linkedToEntity: true, entityId: serviceEntityId, isConfigController: false, configFields: [] },
            { id: uuidv4(), name: "AdminReservationController", linkedToEntity: true, entityId: reservationEntityId, isConfigController: false, configFields: [] },
        ],
        frontControllers: [
            { id: uuidv4(), name: "ServiceList", linkedToEntity: true, entityId: serviceEntityId },
        ],
        tables: [],
        hooks: [
            { id: uuidv4(), name: "displayProductAdditionalInfo", isCustom: false, displayEntity: true, entityId: serviceEntityId },
        ],
        features: [
            {
                id: uuidv4(),
                name: "ProductBooking",
                pageType: "product",
                isMultistore: false,
                fields: [
                    { id: uuidv4(), name: "is_bookable", type: "boolean" },
                ],
            },
        ],
        ajaxEndpoints: [
            { id: uuidv4(), name: "checkAvailability", context: "front", method: "GET", linkedEntity: serviceEntityId },
        ],
        emailTemplates: [
            {
                id: uuidv4(),
                name: "booking_confirmation",
                subject: "Reservation confirmee: {service_name}",
                variables: [
                    { name: "service_name" },
                    { name: "reservation_date" },
                    { name: "customer_name" },
                ],
            },
        ],
        cronJobs: [
            { id: uuidv4(), name: "send_reminders", description: "Envoie des rappels 24h avant", frequency: "0 9 * * *" },
        ],
        consoleCommands: [],
        dashboardWidgets: [
            { id: uuidv4(), name: "TodayReservations", type: "counter", linkedEntity: reservationEntityId },
            { id: uuidv4(), name: "RecentBookings", type: "recent_list", linkedEntity: reservationEntityId },
        ],
    }
}

function buildAdvancedBlogTemplate(): ModuleFormValues {
    const postEntityId = uuidv4()
    const categoryEntityId = uuidv4()
    const tagEntityId = uuidv4()

    return {
        moduleName: "advancedblog",
        authorName: "Author",
        displayName: "Advanced Blog",
        description: "Full-featured blog with gallery, relations, front display, SEO URLs and import/export",
        prestashopVersion: "9",
        hasWelcomePage: true,
        entities: [
            {
                id: postEntityId,
                name: "Post",
                isMultilang: true,
                isMultistore: false,
                hasMainImage: true,
                hasImageGallery: true,
                hasSortPosition: true,
                hasImportExport: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "title", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "content", type: "html", isMultilang: true },
                    { id: uuidv4(), name: "excerpt", type: "text", isMultilang: true },
                    { id: uuidv4(), name: "published_at", type: "date" },
                    { id: uuidv4(), name: "status", type: "enum", enumValues: "draft,published,scheduled" },
                    { id: uuidv4(), name: "active", type: "boolean" },
                ],
                relations: [
                    { id: uuidv4(), targetEntity: "BlogCategory", type: "many_to_one", fieldName: "blog_category" },
                    { id: uuidv4(), targetEntity: "BlogTag", type: "many_to_many", fieldName: "blog_tags" },
                ],
                frontDisplay: {
                    hasHookDisplay: true,
                    hookDisplayLayout: "grid",
                    hookDisplayLimit: 3,
                    hookDisplayShowImage: true,
                    hasDedicatedPage: true,
                    dedicatedPagePagination: true,
                    dedicatedPageItemsPerPage: 10,
                    hasWidget: true,
                    widgetCacheTtl: 1800,
                    hasSeoUrls: true,
                },
            },
            {
                id: categoryEntityId,
                name: "BlogCategory",
                isMultilang: true,
                isMultistore: false,
                hasSortPosition: true,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "name", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "description", type: "text", isMultilang: true },
                    { id: uuidv4(), name: "active", type: "boolean" },
                ],
                relations: [],
            },
            {
                id: tagEntityId,
                name: "BlogTag",
                isMultilang: true,
                isMultistore: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    { id: uuidv4(), name: "name", type: "string", isMultilang: true },
                    { id: uuidv4(), name: "slug", type: "string" },
                ],
                relations: [],
            },
        ],
        adminControllers: [
            { id: uuidv4(), name: "AdminPostController", linkedToEntity: true, entityId: postEntityId, isConfigController: false, configFields: [] },
            { id: uuidv4(), name: "AdminBlogCategoryController", linkedToEntity: true, entityId: categoryEntityId, isConfigController: false, configFields: [] },
            {
                id: uuidv4(),
                name: "AdminBlogSettingsController",
                linkedToEntity: false,
                isConfigController: true,
                configFields: [
                    { id: uuidv4(), name: "blog_title", type: "string", isMultilang: true, isMultistore: false },
                    { id: uuidv4(), name: "posts_per_page", type: "integer", isMultilang: false, isMultistore: false },
                ],
            },
        ],
        frontControllers: [
            { id: uuidv4(), name: "PostList", linkedToEntity: true, entityId: postEntityId },
            { id: uuidv4(), name: "PostDetail", linkedToEntity: true, entityId: postEntityId },
        ],
        tables: [],
        hooks: [
            { id: uuidv4(), name: "displayHome", isCustom: false, displayEntity: true, entityId: postEntityId },
        ],
        features: [],
        ajaxEndpoints: [],
        emailTemplates: [],
        cronJobs: [],
        consoleCommands: [],
        dashboardWidgets: [],
    }
}

export const extendedTemplates: Template[] = [
    {
        metadata: {
            id: "faq-repeater",
            name: "FAQ (Repeater)",
            description: "Module FAQ avec champs répétitifs pour les questions/réponses par catégorie",
            icon: "HelpCircle",
            version: "both",
            category: "content",
            complexity: "moderate",
            tags: ["faq", "repeater", "multilang", "questions"],
            highlights: [
                "Champs répétitifs (sous-entité)",
                "Questions/réponses multilangues",
                "Catégories triables",
            ],
        },
        build: buildFaqTemplate,
    },
    {
        metadata: {
            id: "photo-gallery",
            name: "Galerie Photo",
            description: "Module galerie avec albums multi-images, légendes et affichage front grille/widget",
            icon: "Image",
            version: "both",
            category: "content",
            complexity: "moderate",
            tags: ["galerie", "images", "album", "widget", "seo"],
            highlights: [
                "Galerie multi-images avec légendes",
                "Affichage front : grille + page + widget",
                "URLs SEO-friendly",
            ],
        },
        build: buildGalleryTemplate,
    },
    {
        metadata: {
            id: "b2b-quotation",
            name: "B2B Devis",
            description: "Module B2B avec système de devis, profils entreprise, lignes répétitives et features client",
            icon: "Briefcase",
            version: "both",
            category: "commerce",
            complexity: "complex",
            tags: ["b2b", "devis", "quotation", "repeater", "relations", "email", "dashboard"],
            highlights: [
                "Devis avec lignes produit (repeater)",
                "Relations Quotation → Company",
                "Champs custom client (customer feature)",
                "Email de notification + dashboard widgets",
            ],
        },
        build: buildB2bTemplate,
    },
    {
        metadata: {
            id: "booking-reservation",
            name: "Réservation",
            description: "Module de réservation avec services, créneaux horaires, emails et rappels automatiques",
            icon: "Calendar",
            version: "both",
            category: "commerce",
            complexity: "complex",
            tags: ["booking", "reservation", "cron", "email", "repeater", "relations", "dashboard"],
            highlights: [
                "Créneaux horaires (repeater JSON)",
                "Réservation liée au service (relation)",
                "Email de confirmation",
                "Cron job rappels + dashboard",
            ],
        },
        build: buildBookingTemplate,
    },
    {
        metadata: {
            id: "advanced-blog",
            name: "Blog Avancé",
            description: "Blog complet avec galerie, catégories, tags, front display, SEO et import/export",
            icon: "FileText",
            version: "both",
            category: "content",
            complexity: "complex",
            tags: ["blog", "galerie", "relations", "seo", "import", "widget", "front"],
            highlights: [
                "Articles avec galerie d'images",
                "Relations catégories + tags (ManyToMany)",
                "Page front avec pagination + SEO",
                "Import/Export CSV",
            ],
        },
        build: buildAdvancedBlogTemplate,
    },
]
