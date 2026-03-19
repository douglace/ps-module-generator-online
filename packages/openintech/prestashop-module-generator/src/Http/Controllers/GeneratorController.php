<?php

namespace OpenInTech\PrestashopModuleGenerator\Http\Controllers;

use App\Models\GeneratedModule;
use Illuminate\Routing\Controller;
use OpenInTech\PrestashopModuleGenerator\Http\Requests\GenerateModuleRequest;
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;

class GeneratorController extends Controller
{
    public function index()
    {
        return view('prestashop-generator::generator');
    }

    public function generate(GenerateModuleRequest $request, ModuleGenerator $generator)
    {
        $validated = $request->validated();
        $result = $generator->generateFromArray($validated);

        $zipSize = file_exists($result->zipPath) ? filesize($result->zipPath) : 0;
        $fileCount = 0;
        $zip = new \ZipArchive();
        if ($zip->open($result->zipPath) === true) {
            $fileCount = $zip->numFiles;
            $zip->close();
        }

        GeneratedModule::create([
            'user_id' => auth()->id(),
            'module_name' => $validated['moduleName'] ?? $result->moduleName,
            'display_name' => $validated['displayName'] ?? $result->moduleName,
            'author_name' => $validated['authorName'] ?? '',
            'prestashop_version' => $validated['prestashopVersion'] ?? '9',
            'config' => $validated,
            'file_count' => $fileCount,
            'file_size' => $zipSize,
        ]);

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $result->moduleName . '.zip"',
        ];

        return response()
            ->download($result->zipPath, $result->moduleName . '.zip', $headers)
            ->deleteFileAfterSend(true);
    }
}
