<?php

namespace App\Http\Controllers;

use App\Models\GeneratedModule;
use Illuminate\Http\Request;
use Inertia\Inertia;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;

class ModuleHistoryController extends Controller
{
    public function index(Request $request)
    {
        $modules = GeneratedModule::forUser($request->user()->id)
            ->latest()
            ->paginate(20);

        return Inertia::render('modules/index', [
            'modules' => $modules,
        ]);
    }

    public function show(GeneratedModule $module)
    {
        $this->authorizeModule($module);

        return Inertia::render('modules/show', [
            'module' => $module,
        ]);
    }

    public function regenerate(GeneratedModule $module, ModuleGenerator $generator)
    {
        $this->authorizeModule($module);

        $result = $generator->generateFromArray($module->config);

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $result->moduleName . '.zip"',
        ];

        return response()
            ->download($result->zipPath, $result->moduleName . '.zip', $headers)
            ->deleteFileAfterSend(true);
    }

    public function destroy(GeneratedModule $module)
    {
        $this->authorizeModule($module);

        $module->delete();

        return back()->with('success', 'Module supprimé.');
    }

    private function authorizeModule(GeneratedModule $module): void
    {
        abort_unless($module->user_id === auth()->id(), 403);
    }
}
