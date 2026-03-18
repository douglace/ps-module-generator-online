<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use OpenInTech\PrestashopModuleGenerator\Facades\PrestashopGenerator;
use OpenInTech\PrestashopModuleGenerator\Http\Requests\GenerateModuleRequest;

class HomeController extends Controller
{
    public function index()
    {
        return Inertia::render('home');
    }

    public function generate(GenerateModuleRequest $request)
    {
        $result = PrestashopGenerator::generateFromArray($request->validated());

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $result->moduleName . '.zip"',
        ];

        return response()
            ->download($result->zipPath, $result->moduleName . '.zip', $headers)
            ->deleteFileAfterSend(true);
    }
}
