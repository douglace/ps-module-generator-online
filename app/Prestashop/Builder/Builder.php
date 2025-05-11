<?php

namespace App\Prestashop\Builder;

use Binafy\LaravelStub\Facades\LaravelStub;
use App\Prestashop\Query\Query;
use App\Prestashop\Scaffold;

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
        $paths = $this->scaffold->getScaffold($this->query->getVersion());

        foreach ($paths as $path) {
            $this->buildFile($path);
        }
    }

    private function buildFile(string $path)
    {
        $path = $this->query->getStubPath() . $path;

        LaravelStub::from($path)
            ->to($this->query->getModulePath())
            ->name($this->query->getModuleName())
            ->ext('php')
            ->replaces($this->query->toArray())
            ->generate()
        ;
    }
}
