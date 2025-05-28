<?php

namespace App\Prestashop\Builder;

use App\Prestashop\Scaffold\MainScaffoldInterface;
use Binafy\LaravelStub\Facades\LaravelStub;
use App\Prestashop\Query\Query;
use App\Prestashop\Scaffold;
use App\Prestashop\Stub;

class Builder
{
    private $query;
    private $scaffold;

    public function __construct(Query $query, Scaffold $scaffold)
    {
        $this->query = $query;
        $this->scaffold = $scaffold;
    }

    public function build()
    {
        @mkdir($this->query->getModulePath());
        $class = $this->scaffold->getScaffold($this->query->getVersion());

        if (class_exists($class) && is_subclass_of($class, MainScaffoldInterface::class)) {
            /** @var MainScaffoldInterface $instance */
            $instance = new $class($this->query); // Tu peux l’instancier en toute sécurité
        } else {
            throw new \RuntimeException("Classe invalide ou ne respecte pas MainScaffoldInterface: $class");
        }

        $stubs = $instance->handle();
        //dd($stubs);
        foreach ($stubs as $stub) {
            if ($stub->canGenerate()) {
                $this->buildFile($stub);
            }
        }
    }

    private function buildFile(Stub $stub)
    {

        try {
            $directory = $stub->getTo();

            if (!is_dir($directory)) {
                if (!mkdir($directory, 0775, true) && !is_dir($directory)) {
                    throw new \RuntimeException("Impossible de créer le répertoire : $directory");
                }
            }
            LaravelStub::from($stub->getFrom())
                ->to($stub->getTo())
                ->name($stub->getName())
                ->ext($stub->getExt())
                ->replaces($stub->getReplaces())
                ->conditions($stub->getConditions())
                ->generate()
            ;
        } catch (\Exception $e) {
            dump($e->getMessage());
            dd($stub, dirname($stub->getTo()));
        }
        // $path = $this->query->getStubPath() . $path;

        // LaravelStub::from($path)
        //     ->to($this->query->getModulePath())
        //     ->name($this->query->getModuleName())
        //     ->ext('php')
        //     ->replaces($this->query->toArray())
        //     ->generate()
        // ;
    }
}
