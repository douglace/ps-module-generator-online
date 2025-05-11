<?php

namespace App\Prestashop;


use ZipArchive;
use App\Prestashop\Query\Query;
use App\Prestashop\Builder\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class Prestashop
{
    public function __construct(private Query $query) {}

    public function getQuery(): Query
    {
        return $this->query;
    }

    public function handle()
    {
        $builder = new Builder($this->query, new Scaffold());
        $builder->build();

        return $this->zip();
    }

    public function zip()
    {
        $fullPath = $this->query->getModulePath();

        if (!file_exists($fullPath) || !is_dir($fullPath)) {
            abort(404, 'Dossier non trouvé');
        }
        $zipFileName = basename($this->query->getModuleName()) . '.zip';
        $zipFilePath = Storage::path('temp/' . $zipFileName);

        if (!Storage::exists('temp')) {
            Storage::makeDirectory('temp');
        }


        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($fullPath),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                // Ignorer les répertoires (ils seront créés automatiquement)
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($fullPath) + 1);

                    $zip->addFile($filePath, $relativePath);
                }
            }

            $zip->close();
        } else {
            abort(500, 'Impossible de créer l\'archive zip');
        }

        return $zipFilePath;
    }

    public function clear()
    {
        $path = $this->query->getModulePath();

        if (File::exists($path)) {
            File::deleteDirectory($path);
        }
    }
}
