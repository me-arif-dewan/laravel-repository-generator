<?php

namespace MeArifDewan\RepositoryGenerator;

use Illuminate\Support\ServiceProvider;
use MeArifDewan\RepositoryGenerator\Commands\RepositoryMakeCommand;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;

class RepositoryGeneratorServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package config
        $this->mergeConfigFrom(
            __DIR__.'/../config/repository-generator.php',
            'repository-generator'
        );

        // Register ClassResolver as singleton
        $this->app->singleton(ClassResolver::class, function ($app) {
            return new ClassResolver($app->getNamespace());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Register Artisan command
            $this->commands([
                RepositoryMakeCommand::class,
            ]);

            // Publish configuration
            $this->publishes([
                __DIR__.'/../config/repository-generator.php' => config_path('repository-generator.php'),
            ], 'repository-generator-config');

            // Publish stubs
            $this->publishes([
                __DIR__.'/../stubs/repository.stub' => base_path('stubs/repository.stub'),
            ], 'repository-generator-stubs');

            // Publish all
            $this->publishes([
                __DIR__.'/../config/repository-generator.php' => config_path('repository-generator.php'),
                __DIR__.'/../stubs/repository.stub' => base_path('stubs/repository.stub'),
            ], 'repository-generator');
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            ClassResolver::class,
            RepositoryMakeCommand::class,
        ];
    }
}
