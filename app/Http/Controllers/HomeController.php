<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrestashopModuleRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Prestashop\Prestashop;
use App\Prestashop\Query\Query;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        return Inertia::render('home');
    }

    public function generate(PrestashopModuleRequest $request)
    {
        $query = new Query();

        $query->fromRequest($request);

        $prestashop = new Prestashop($query);
        $zipFilePath = $prestashop->handle();

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $query->getModuleName() . '.zip"'
        ];

        // return redirect()
        //     ->back()
        //     ->with('success', 'Module generated successfully')
        // ;

        //$prestashop->clear();

        return response()
            ->download($zipFilePath, $query->getModuleName() . '.zip', $headers)
            ->deleteFileAfterSend(true)
        ;
    }
}
