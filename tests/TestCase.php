<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Les tests n'ont pas besoin des assets compilés : on évite l'erreur
        // « Vite manifest not found » quand le build n'a pas été exécuté (ex. CI).
        $this->withoutVite();
    }
}
