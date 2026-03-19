<?php

namespace App\Http\Controllers;

use App\Models\GeneratedModule;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $userId = $request->user()->id;

        $recentModules = GeneratedModule::forUser($userId)
            ->latest()
            ->take(5)
            ->get();

        $totalModules = GeneratedModule::forUser($userId)->count();
        $thisMonthModules = GeneratedModule::forUser($userId)
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        $favoriteVersion = GeneratedModule::forUser($userId)
            ->selectRaw('prestashop_version, count(*) as count')
            ->groupBy('prestashop_version')
            ->orderByDesc('count')
            ->first();

        return Inertia::render('dashboard', [
            'recentModules' => $recentModules,
            'stats' => [
                'totalModules' => $totalModules,
                'thisMonthModules' => $thisMonthModules,
                'favoriteVersion' => $favoriteVersion?->prestashop_version,
            ],
        ]);
    }
}
