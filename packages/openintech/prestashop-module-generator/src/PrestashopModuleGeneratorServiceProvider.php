<?php

namespace OpenInTech\PrestashopModuleGenerator;

use Illuminate\Support\ServiceProvider;
use OpenInTech\PrestashopModuleGenerator\Console\GenerateModuleCommand;
use OpenInTech\PrestashopModuleGenerator\Console\TestTemplateCommand;

class PrestashopModuleGeneratorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/prestashop-generator.php',
            'prestashop-generator'
        );

        $this->app->singleton(ScaffoldRegistry::class, function () {
            return new ScaffoldRegistry();
        });

        $this->app->singleton(ModuleGenerator::class, function ($app) {
            return new ModuleGenerator($app->make(ScaffoldRegistry::class));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/prestashop-generator.php' => config_path('prestashop-generator.php'),
        ], 'prestashop-generator-config');

        $this->publishes([
            __DIR__ . '/../stubs' => resource_path('prestashop-stubs'),
        ], 'prestashop-generator-stubs');

        $this->publishes([
            __DIR__ . '/../public/build' => public_path('vendor/prestashop-generator/build'),
        ], 'prestashop-generator-assets');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'prestashop-generator');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/prestashop-generator'),
        ], 'prestashop-generator-views');

        if (config('prestashop-generator.routes.enabled', true)) {
            $this->loadRoutes();
        }

        if ($this->app->runningInConsole()) {
            $this->commands([
                GenerateModuleCommand::class,
                TestTemplateCommand::class,
            ]);
        }
    }

    protected function loadRoutes(): void
    {
        $prefix = config('prestashop-generator.routes.prefix', 'prestashop-generator');
        $middleware = config('prestashop-generator.routes.middleware', ['web']);

        $this->app['router']
            ->prefix($prefix)
            ->middleware($middleware)
            ->group(__DIR__ . '/../routes/web.php');
    }
}
