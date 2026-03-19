import { Plus } from "lucide-react"
import AppLayout from "@/layouts/app-layout"
import { type BreadcrumbItem } from "@/types"
import { Head } from "@inertiajs/react"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { StatsCards } from "@/components/dashboard/stats-cards"
import { RecentModulesTable } from "@/components/dashboard/recent-modules-table"
import { SavedConfigsGrid } from "@/components/dashboard/saved-configs-grid"
import type { GeneratedModuleData, DashboardStats } from "@/components/dashboard/types"
import type { ModuleFormValues } from "@/components/generator/schema"

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Dashboard", href: "/dashboard" },
]

interface DashboardProps {
    recentModules: GeneratedModuleData[]
    stats: DashboardStats
}

export default function Dashboard({ recentModules, stats }: DashboardProps) {
    const generatorPrefix = "/prestashop-generator"

    const handleLoadInEditor = (module: GeneratedModuleData) => {
        const config = module.config as unknown as ModuleFormValues
        sessionStorage.setItem("load-config", JSON.stringify(config))
        window.location.href = generatorPrefix
    }

    const handleOpenInGenerator = (config: ModuleFormValues) => {
        sessionStorage.setItem("load-config", JSON.stringify(config))
        window.location.href = generatorPrefix
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex flex-col gap-6 p-4 lg:p-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">Dashboard</h1>
                        <p className="text-sm text-muted-foreground">
                            Gérez vos modules PrestaShop générés
                        </p>
                    </div>
                    <Button
                        onClick={() => window.location.href = generatorPrefix}
                    >
                        <Plus className="h-4 w-4" />
                        Nouveau module
                    </Button>
                </div>

                {/* Stats */}
                <StatsCards
                    totalModules={stats.totalModules}
                    thisMonthModules={stats.thisMonthModules}
                    favoriteVersion={stats.favoriteVersion}
                />

                {/* Recent modules */}
                <Card>
                    <CardHeader>
                        <CardTitle>Derniers modules générés</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <RecentModulesTable
                            modules={recentModules}
                            onLoadInEditor={handleLoadInEditor}
                        />
                    </CardContent>
                </Card>

                {/* Saved configs */}
                <Card>
                    <CardHeader>
                        <CardTitle>Configurations locales</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <SavedConfigsGrid onOpenInGenerator={handleOpenInGenerator} />
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    )
}
