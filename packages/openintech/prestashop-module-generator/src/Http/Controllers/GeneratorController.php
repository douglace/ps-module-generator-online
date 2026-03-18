<?php

namespace OpenInTech\PrestashopModuleGenerator\Http\Controllers;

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
        $result = $generator->generateFromArray($request->validated());

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $result->moduleName . '.zip"',
        ];

        return response()
            ->download($result->zipPath, $result->moduleName . '.zip', $headers)
            ->deleteFileAfterSend(true);
    }
}
