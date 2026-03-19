export interface GeneratedModuleData {
    id: number
    module_name: string
    display_name: string
    author_name: string
    prestashop_version: "8" | "9"
    config: Record<string, unknown>
    file_count: number
    file_size: number
    created_at: string
    updated_at: string
}

export interface DashboardStats {
    totalModules: number
    thisMonthModules: number
    favoriteVersion: string | null
}
