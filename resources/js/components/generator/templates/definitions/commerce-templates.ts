import { v4 as uuidv4 } from "uuid"

import type { ModuleFormValues } from "@/components/generator/schema"
import type { Template } from "../types"

function buildProductExtensionTemplate(): ModuleFormValues {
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
                    {
                        id: uuidv4(),
                        name: "extra_description",
                        type: "text",
                        isLangField: true,
                    },
                ],
            },
        ],
    }
}

function buildPaymentTemplate(): ModuleFormValues {
    return {
        moduleName: "mypayment",
        authorName: "Author",
        displayName: "My Payment Module",
        description:
            "Payment module with API configuration and order validation",
        prestashopVersion: "9",
        entities: [],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminPaymentConfigController",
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
                        name: "api_secret",
                        type: "string",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "sandbox_mode",
                        type: "boolean",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "payment_method",
                        type: "enum",
                        isMultilang: false,
                        isMultistore: false,
                        enumValues: "card,bank_transfer,mobile_money",
                    },
                ],
            },
        ],
        frontControllers: [],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "actionValidateOrder",
                isCustom: false,
                displayEntity: false,
            },
            {
                id: uuidv4(),
                name: "displayOrderConfirmation",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [],
    }
}

function buildCarrierTemplate(): ModuleFormValues {
    const carrierEntityId = uuidv4()

    return {
        moduleName: "mycarrier",
        authorName: "Author",
        displayName: "My Carrier Module",
        description:
            "Carrier management module with shipping zones and pricing",
        prestashopVersion: "9",
        entities: [
            {
                id: carrierEntityId,
                name: "CarrierZone",
                isMultilang: false,
                isMultistore: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [
                    {
                        id: uuidv4(),
                        name: "zone_name",
                        type: "string",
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
                        name: "max_weight",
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
        ],
        adminControllers: [
            {
                id: uuidv4(),
                name: "AdminCarrierConfigController",
                linkedToEntity: false,
                isConfigController: true,
                configFields: [
                    {
                        id: uuidv4(),
                        name: "carrier_name",
                        type: "string",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "tracking_url",
                        type: "string",
                        isMultilang: false,
                        isMultistore: false,
                    },
                    {
                        id: uuidv4(),
                        name: "free_shipping_threshold",
                        type: "decimal",
                        isMultilang: false,
                        isMultistore: false,
                    },
                ],
            },
        ],
        frontControllers: [],
        tables: [],
        hooks: [
            {
                id: uuidv4(),
                name: "actionCart",
                isCustom: false,
                displayEntity: false,
            },
        ],
        features: [],
    }
}

export const commerceTemplates: Template[] = [
    {
        metadata: {
            id: "product-extension",
            name: "Extension Produit",
            description:
                "Étend la fiche produit avec des champs personnalisés et un hook actionProduct.",
            icon: "ShoppingCart",
            version: "both",
            category: "commerce",
            complexity: "simple",
            tags: [
                "produit",
                "product",
                "extension",
                "features",
                "champs",
            ],
            highlights: [
                "Feature ProductExtra sur la page produit",
                "Champ texte extra_info",
                "Champ multilingue extra_description",
                "Hook actionProduct",
            ],
        },
        build: buildProductExtensionTemplate,
    },
    {
        metadata: {
            id: "payment",
            name: "Module Paiement",
            description:
                "Module de paiement avec configuration API, mode sandbox/live et validation de commande.",
            icon: "CreditCard",
            version: "both",
            category: "commerce",
            complexity: "moderate",
            tags: [
                "paiement",
                "payment",
                "api",
                "sandbox",
                "commande",
                "order",
            ],
            highlights: [
                "Configuration API (key, secret, sandbox mode)",
                "Enum mode de paiement (card, bank, mobile)",
                "Hook actionValidateOrder",
                "Hook displayOrderConfirmation",
            ],
        },
        build: buildPaymentTemplate,
    },
    {
        metadata: {
            id: "carrier",
            name: "Transporteur",
            description:
                "Module transporteur avec gestion des zones, prix et poids maximum.",
            icon: "Truck",
            version: "both",
            category: "commerce",
            complexity: "moderate",
            tags: [
                "transporteur",
                "carrier",
                "livraison",
                "shipping",
                "zones",
            ],
            highlights: [
                "Entité CarrierZone (zone, price, weight)",
                "Configuration transporteur (nom, tracking URL)",
                "Seuil de livraison gratuite",
                "Hook actionCart",
            ],
        },
        build: buildCarrierTemplate,
    },
]
