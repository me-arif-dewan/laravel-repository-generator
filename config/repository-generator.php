<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Repository Namespace
    |--------------------------------------------------------------------------
    |
    | This value determines the default namespace for generated repositories.
    | You can customize this based on your application structure.
    |
    */
    'namespace' => env('REPOSITORY_NAMESPACE', 'App\\Repositories'),

    /*
    |--------------------------------------------------------------------------
    | Default Repository Directory
    |--------------------------------------------------------------------------
    |
    | This determines where repository files will be created.
    |
    */
    'directory' => env('REPOSITORY_DIRECTORY', 'app/Repositories'),

    /*
    |--------------------------------------------------------------------------
    | Stub Path
    |--------------------------------------------------------------------------
    |
    | Path to the custom stub file. If null, uses the package default.
    |
    */
    'stub_path' => env('REPOSITORY_STUB_PATH', null),

    /*
    |--------------------------------------------------------------------------
    | Auto-Binding
    |--------------------------------------------------------------------------
    |
    | Automatically bind repositories to interfaces in service provider.
    | Can be overridden with --bind flag.
    |
    */
    'auto_bind' => env('REPOSITORY_AUTO_BIND', false),

    /*
    |--------------------------------------------------------------------------
    | Service Provider Path
    |--------------------------------------------------------------------------
    |
    | The service provider where bindings will be registered.
    |
    */
    'service_provider' => env('REPOSITORY_SERVICE_PROVIDER', 'App\\Providers\\AppServiceProvider'),

    /*
    |--------------------------------------------------------------------------
    | Model Namespace
    |--------------------------------------------------------------------------
    |
    | Default namespace for Eloquent models.
    |
    */
    'model_namespace' => env('MODEL_NAMESPACE', 'App\\Models'),

    /*
    |--------------------------------------------------------------------------
    | Interface Namespace
    |--------------------------------------------------------------------------
    |
    | Default namespace for repository interfaces/contracts.
    |
    */
    'interface_namespace' => env('INTERFACE_NAMESPACE', 'App\\Contracts'),

    /*
    |--------------------------------------------------------------------------
    | Default Methods
    |--------------------------------------------------------------------------
    |
    | Default CRUD methods to include when generating without an interface.
    | Set too false to generate empty repository.
    |
    */
    'default_methods' => [
        'find',
        'all',
        'create',
        'update',
        'delete',
    ],

    /*
    |--------------------------------------------------------------------------
    | Use Docblocks
    |--------------------------------------------------------------------------
    |
    | Include docblocks in generated methods.
    |
    */
    'use_docblocks' => env('REPOSITORY_USE_DOCBLOCKS', true),
];
