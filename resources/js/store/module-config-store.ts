import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import { type ModuleFormValues } from '@/components/generator/schema'

interface ConfigVersion {
    data: ModuleFormValues
    savedAt: string
    label?: string
}

interface ConfigEntry {
    current: ModuleFormValues
    createdAt: string
    updatedAt: string
    versions: ConfigVersion[]
}

interface ModuleConfigState {
    configs: Record<string, ConfigEntry>
    addConfig: (config: ModuleFormValues) => boolean
    removeConfig: (moduleName: string) => void
    updateConfig: (moduleName: string, config: ModuleFormValues) => boolean
    forkConfig: (sourceName: string, newName: string) => boolean
    restoreVersion: (moduleName: string, versionIndex: number) => boolean
    getAllConfigs: () => Record<string, ModuleFormValues>
    getConfig: (moduleName: string) => ModuleFormValues | undefined
    getConfigEntry: (moduleName: string) => ConfigEntry | undefined
    configExists: (moduleName: string) => boolean
}

const MAX_VERSIONS = 10

export const useModuleConfigStore = create<ModuleConfigState>()(
    persist(
        (set, get) => ({
            configs: {},

            addConfig: (config) => {
                if (get().configExists(config.moduleName)) {
                    return false
                }

                const now = new Date().toISOString()
                set((state) => ({
                    configs: {
                        ...state.configs,
                        [config.moduleName]: {
                            current: config,
                            createdAt: now,
                            updatedAt: now,
                            versions: [{
                                data: config,
                                savedAt: now,
                                label: 'Création initiale',
                            }],
                        }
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
                if (moduleName !== config.moduleName && get().configExists(config.moduleName)) {
                    return false
                }

                const now = new Date().toISOString()
                const existing = get().configs[moduleName]

                set((state) => {
                    const newConfigs = { ...state.configs }
                    if (moduleName !== config.moduleName) {
                        delete newConfigs[moduleName]
                    }

                    const prevVersions = existing?.versions ?? []
                    const versions = [
                        { data: config, savedAt: now },
                        ...prevVersions,
                    ].slice(0, MAX_VERSIONS)

                    newConfigs[config.moduleName] = {
                        current: config,
                        createdAt: existing?.createdAt ?? now,
                        updatedAt: now,
                        versions,
                    }
                    return { configs: newConfigs }
                })
                return true
            },

            forkConfig: (sourceName, newName) => {
                if (get().configExists(newName)) {
                    return false
                }

                const source = get().configs[sourceName]
                if (!source) {
                    return false
                }

                const now = new Date().toISOString()
                const forkedData = {
                    ...source.current,
                    moduleName: newName,
                    displayName: source.current.displayName + ' (fork)',
                }

                set((state) => ({
                    configs: {
                        ...state.configs,
                        [newName]: {
                            current: forkedData,
                            createdAt: now,
                            updatedAt: now,
                            versions: [{
                                data: forkedData,
                                savedAt: now,
                                label: `Fork de ${sourceName}`,
                            }],
                        }
                    }
                }))
                return true
            },

            restoreVersion: (moduleName, versionIndex) => {
                const entry = get().configs[moduleName]
                if (!entry || !entry.versions[versionIndex]) {
                    return false
                }

                const now = new Date().toISOString()
                const restored = entry.versions[versionIndex].data

                set((state) => ({
                    configs: {
                        ...state.configs,
                        [moduleName]: {
                            ...entry,
                            current: restored,
                            updatedAt: now,
                            versions: [
                                { data: restored, savedAt: now, label: `Restauré depuis v${entry.versions.length - versionIndex}` },
                                ...entry.versions,
                            ].slice(0, MAX_VERSIONS),
                        }
                    }
                }))
                return true
            },

            // Backwards-compatible: return flat config values
            getAllConfigs: () => {
                const entries = get().configs
                const flat: Record<string, ModuleFormValues> = {}
                for (const [key, entry] of Object.entries(entries)) {
                    flat[key] = entry.current ?? entry as any
                }
                return flat
            },

            getConfig: (moduleName) => {
                const entry = get().configs[moduleName]
                if (!entry) return undefined
                return entry.current ?? entry as any
            },

            getConfigEntry: (moduleName) => get().configs[moduleName],

            configExists: (moduleName) => moduleName in get().configs,
        }),
        {
            name: 'module-configs-storage',
            storage: createJSONStorage(() => localStorage),
            version: 2,
            migrate: (persistedState: any, version: number) => {
                if (version < 2) {
                    // Migrate from v1 (flat configs) to v2 (ConfigEntry with versions)
                    const oldConfigs = persistedState?.configs ?? {}
                    const newConfigs: Record<string, ConfigEntry> = {}
                    const now = new Date().toISOString()

                    for (const [key, value] of Object.entries(oldConfigs)) {
                        const config = value as ModuleFormValues
                        if (config && typeof config === 'object' && 'moduleName' in config) {
                            newConfigs[key] = {
                                current: config,
                                createdAt: now,
                                updatedAt: now,
                                versions: [{ data: config, savedAt: now, label: 'Migration v1→v2' }],
                            }
                        }
                    }
                    return { ...persistedState, configs: newConfigs }
                }
                return persistedState
            },
        }
    )
)
