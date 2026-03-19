"use client"

import { useState } from "react"
import { zodResolver } from "@hookform/resolvers/zod"
import { useForm } from "react-hook-form"
import axios from "axios"
import { z } from "zod"

import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import { ModuleFormValues, moduleFormSchema } from "./schema"
import { BasicInfoTab } from "./tabs/basic-info-tab"
import { EntitiesTab } from "./tabs/entities-tab"
import { ControllersTab } from "./tabs/controllers-tab"
import { TablesTab } from "./tabs/tables-tab"
import { HooksTab } from "./tabs/hooks-tab"
import { FeaturesTab } from "./tabs/features-tab"
import { Button } from "@/components/ui/button"
import { Form } from "@/components/ui/form"
import { SavedConfigs } from "./saved-configs"
import { useModuleConfigStore } from "@/store/module-config-store"
import { Save } from "lucide-react"
import { toast } from "sonner"

export function ModuleForm() {
    const [loading, setLoading] = useState(false)
    const { addConfig, updateConfig, configExists } = useModuleConfigStore()

    // Définir le formulaire avec react-hook-form et zod
    const form = useForm<ModuleFormValues>({
        resolver: zodResolver(moduleFormSchema) as any, // Cast temporaire pour éviter les erreurs TypeScript
        defaultValues: {
            moduleName: "",
            authorName: "",
            displayName: "",
            description: "",
            prestashopVersion: "9" as const,
            entities: [],
            adminControllers: [],
            frontControllers: [],
            tables: [],
            hooks: [],
            features: [],
        },
    })

    // Charger une configuration
    const loadConfig = (config: ModuleFormValues) => {
        form.reset(config)
        toast("Configuration chargée", {
            description: `La configuration du module ${config.moduleName} a été chargée.`,
        })
    }

    // Enregistrer la configuration actuelle
    const saveConfig = () => {
        const data = form.getValues()

        // Vérifier si les données sont valides
        if (!data.moduleName || !data.authorName) {
            toast.error("Informations incomplètes", {
                description: "Veuillez remplir au moins le nom du module et le nom de l'auteur.",
            })
            return
        }

        // Vérifier si une configuration avec ce nom existe déjà
        const exists = configExists(data.moduleName)
        let success = false

        if (exists) {
            // Mettre à jour la configuration existante
            success = updateConfig(data.moduleName, data)
            if (success) {
                toast.success("Configuration mise à jour", {
                    description: `La configuration du module ${data.moduleName} a été mise à jour.`,
                })
            } else {
                toast.error("Impossible de mettre à jour la configuration.", {
                    description: "Impossible de mettre à jour la configuration.",
                })
            }
        } else {
            // Ajouter une nouvelle configuration
            success = addConfig(data)
            if (success) {
                toast.success("Configuration enregistrée", {
                    description: `La configuration du module ${data.moduleName} a été enregistrée.`,
                })
            } else {
                toast.error("Impossible d'enregistrer la configuration.", {
                    description: "Impossible d'enregistrer la configuration.",
                })
            }
        }
    }

    // Gérer la soumission du formulaire
    async function onSubmit(data: ModuleFormValues) {
        setLoading(true)

        try {
            // Enregistrer d'abord la configuration
            addConfig(data)

            // Envoyer les données au serveur
            const apiUrl = (window as any).__PS_GENERATOR_API_URL__ || '/prestashop-generator/generate'
            const response = await axios.post(apiUrl, data, {
                responseType: 'blob',
            })

            // Créer un lien de téléchargement pour le fichier zip
            const url = window.URL.createObjectURL(new Blob([response.data]))
            const link = document.createElement('a')
            link.href = url

            // Récupérer le nom du fichier depuis les en-têtes ou utiliser un nom par défaut
            const contentDisposition = response.headers['content-disposition']
            let fileName = `${data.moduleName}.zip`

            if (contentDisposition) {
                const fileNameMatch = contentDisposition.match(/filename="(.+)"/)
                if (fileNameMatch && fileNameMatch.length === 2) {
                    fileName = fileNameMatch[1]
                }
            }

            link.setAttribute('download', fileName)
            document.body.appendChild(link)
            link.click()

            // Nettoyer
            link.remove()
            window.URL.revokeObjectURL(url)
        } catch (error) {
            console.error('Erreur lors du téléchargement:', error)
            toast.error("Une erreur est survenue lors de la génération du module", {
                description: "Une erreur est survenue lors de la génération du module",
            })
        } finally {
            setLoading(false)
        }
    }

    return (
        <div className="container max-w-5xl mx-auto py-8 px-4 animate-in fade-in-50 duration-500">
            <div className="flex flex-col gap-2 mb-8">
                <div className="flex justify-between items-center">
                    <h1 className="text-3xl font-bold">Générateur de Module Prestashop</h1>
                    <div className="flex gap-2">
                        <SavedConfigs onSelect={loadConfig} />
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            className="gap-2"
                            onClick={saveConfig}
                        >
                            <Save className="h-4 w-4" />
                            Enregistrer
                        </Button>
                    </div>
                </div>
                <p className="text-muted-foreground">
                    Créez facilement un module Prestashop personnalisé avec des entités, des controllers et des hooks
                </p>
            </div>

            <Form {...form}>
                <form onSubmit={form.handleSubmit(onSubmit as any)} className="space-y-8">
                    <Tabs defaultValue="basic-info" className="w-full">
                        <TabsList className="grid grid-cols-6 mb-8">
                            <TabsTrigger value="basic-info">Informations</TabsTrigger>
                            <TabsTrigger value="entities">Entités</TabsTrigger>
                            <TabsTrigger value="controllers">Controllers</TabsTrigger>
                            <TabsTrigger value="tables">Tables</TabsTrigger>
                            <TabsTrigger value="hooks">Hooks</TabsTrigger>
                            <TabsTrigger value="features">Features</TabsTrigger>
                        </TabsList>

                        <TabsContent value="basic-info" className="space-y-6">
                            <BasicInfoTab control={form.control} />
                        </TabsContent>

                        <TabsContent value="entities" className="space-y-6">
                            <EntitiesTab
                                control={form.control}
                                entities={form.watch("entities")}
                                setValue={form.setValue}
                                prestashopVersion={form.watch("prestashopVersion")}
                            />
                        </TabsContent>

                        <TabsContent value="controllers" className="space-y-6">
                            <ControllersTab
                                control={form.control}
                                entities={form.watch("entities")}
                                adminControllers={form.watch("adminControllers")}
                                frontControllers={form.watch("frontControllers")}
                                setValue={form.setValue}
                            />
                        </TabsContent>

                        <TabsContent value="tables" className="space-y-6">
                            <TablesTab
                                control={form.control}
                                tables={form.watch("tables")}
                                setValue={form.setValue}
                            />
                        </TabsContent>

                        <TabsContent value="hooks" className="space-y-6">
                            <HooksTab
                                control={form.control}
                                entities={form.watch("entities")}
                                hooks={form.watch("hooks")}
                                setValue={form.setValue}
                            />
                        </TabsContent>

                        <TabsContent value="features" className="space-y-6">
                            <FeaturesTab
                                control={form.control}
                                features={form.watch("features")}
                                setValue={form.setValue}
                            />
                        </TabsContent>
                    </Tabs>

                    <div className="flex justify-end">
                        <Button
                            type="submit"
                            size="lg"
                            disabled={loading}
                            className="gap-2"
                        >
                            {loading ? (
                                <>
                                    <svg className="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Génération en cours...
                                </>
                            ) : "Générer le module"}
                        </Button>
                    </div>
                </form>
            </Form>
        </div>
    )
} 