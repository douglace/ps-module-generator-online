import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import { type ModuleFormValues } from '@/components/module-form/schema'

interface ModuleConfigState {
    configs: Record<string, ModuleFormValues>
    addConfig: (config: ModuleFormValues) => boolean
    removeConfig: (moduleName: string) => void
    updateConfig: (moduleName: string, config: ModuleFormValues) => boolean
    getAllConfigs: () => Record<string, ModuleFormValues>
    getConfig: (moduleName: string) => ModuleFormValues | undefined
    configExists: (moduleName: string) => boolean
}

export const useModuleConfigStore = create<ModuleConfigState>()(
    persist(
        (set, get) => ({
            configs: {},

            addConfig: (config) => {
                // Vérifier si une configuration avec ce nom existe déjà
                if (get().configExists(config.moduleName)) {
                    return false
                }

                set((state) => ({
                    configs: {
                        ...state.configs,
                        [config.moduleName]: config
                    }
                }))
                return true
            },

            removeConfig: (moduleName) => {
                set((state) => {
                    const newConfigs = { ...state.configs }
                    delete newConfigs[moduleName]
                    return { configs: newConfigs }
                })
            },

            updateConfig: (moduleName, config) => {
                // Si on change le nom du module et que le nouveau nom existe déjà
                if (moduleName !== config.moduleName && get().configExists(config.moduleName)) {
                    return false
                }

                set((state) => {
                    const newConfigs = { ...state.configs }
                    // Supprimer l'ancienne entrée si le nom a changé
                    if (moduleName !== config.moduleName) {
                        delete newConfigs[moduleName]
                    }
                    // Ajouter ou mettre à jour la configuration
                    newConfigs[config.moduleName] = config
                    return { configs: newConfigs }
                })

                return true
            },

            getAllConfigs: () => get().configs,

            getConfig: (moduleName) => get().configs[moduleName],

            configExists: (moduleName) => Object.keys(get().configs).includes(moduleName)
        }),
        {
            name: 'module-configs-storage',
            storage: createJSONStorage(() => localStorage)
        }
    )
) 