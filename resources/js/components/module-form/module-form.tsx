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
import { Button } from "@/components/ui/button"
import { Form } from "@/components/ui/form"

export function ModuleForm() {
    const [loading, setLoading] = useState(false)

    // Définir le formulaire avec react-hook-form et zod
    const form = useForm<ModuleFormValues>({
        resolver: zodResolver(moduleFormSchema),
        defaultValues: {
            moduleName: "",
            authorName: "",
            entities: [],
            adminControllers: [],
            frontControllers: [],
            tables: [],
            hooks: [],
        },
    })

    // Gérer la soumission du formulaire
    async function onSubmit(data: ModuleFormValues) {
        setLoading(true)

        try {
            // Envoyer les données au serveur
            const response = await axios.post('/module/generate', data, {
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
            alert('Une erreur est survenue lors de la génération du module')
        } finally {
            setLoading(false)
        }
    }

    return (
        <div className="container max-w-5xl mx-auto py-8 px-4 animate-in fade-in-50 duration-500">
            <div className="flex flex-col gap-2 mb-8">
                <h1 className="text-3xl font-bold">Générateur de Module Prestashop</h1>
                <p className="text-muted-foreground">
                    Créez facilement un module Prestashop personnalisé avec des entités, des controllers et des hooks
                </p>
            </div>

            <Form {...form}>
                <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-8">
                    <Tabs defaultValue="basic-info" className="w-full">
                        <TabsList className="grid grid-cols-5 mb-8">
                            <TabsTrigger value="basic-info">Informations</TabsTrigger>
                            <TabsTrigger value="entities">Entités</TabsTrigger>
                            <TabsTrigger value="controllers">Controllers</TabsTrigger>
                            <TabsTrigger value="tables">Tables</TabsTrigger>
                            <TabsTrigger value="hooks">Hooks</TabsTrigger>
                        </TabsList>

                        <TabsContent value="basic-info" className="space-y-6">
                            <BasicInfoTab control={form.control} />
                        </TabsContent>

                        <TabsContent value="entities" className="space-y-6">
                            <EntitiesTab
                                control={form.control}
                                entities={form.watch("entities")}
                                setValue={form.setValue}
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