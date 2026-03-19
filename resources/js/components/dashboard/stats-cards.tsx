import { Box, Calendar, TrendingUp } from "lucide-react"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"

interface StatsCardsProps {
    totalModules: number
    thisMonthModules: number
    favoriteVersion: string | null
}

export function StatsCards({ totalModules, thisMonthModules, favoriteVersion }: StatsCardsProps) {
    return (
        <div className="grid gap-4 md:grid-cols-3">
            <Card>
                <CardHeader className="flex flex-row items-center justify-between pb-2">
                    <CardTitle className="text-sm font-medium text-muted-foreground">
                        Total modules
                    </CardTitle>
                    <Box className="h-4 w-4 text-primary" />
                </CardHeader>
                <CardContent>
                    <div className="text-2xl font-bold">{totalModules}</div>
                    <p className="text-xs text-muted-foreground">modules générés au total</p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader className="flex flex-row items-center justify-between pb-2">
                    <CardTitle className="text-sm font-medium text-muted-foreground">
                        Ce mois-ci
                    </CardTitle>
                    <Calendar className="h-4 w-4 text-primary" />
                </CardHeader>
                <CardContent>
                    <div className="text-2xl font-bold">{thisMonthModules}</div>
                    <p className="text-xs text-muted-foreground">modules ce mois</p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader className="flex flex-row items-center justify-between pb-2">
                    <CardTitle className="text-sm font-medium text-muted-foreground">
                        Version favorite
                    </CardTitle>
                    <TrendingUp className="h-4 w-4 text-primary" />
                </CardHeader>
                <CardContent>
                    <div className="text-2xl font-bold">
                        {favoriteVersion ? `PS ${favoriteVersion}` : "\u2014"}
                    </div>
                    <p className="text-xs text-muted-foreground">version la plus utilisée</p>
                </CardContent>
            </Card>
        </div>
    )
}
