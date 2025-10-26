<?php

namespace MeArifDewan\RepositoryGenerator\Supports;

use Illuminate\Support\Str;
use MeArifDewan\RepositoryGenerator\Concerns\ResolvesClasses;
use MeArifDewan\RepositoryGenerator\Contracts\ResolverInterface;

class ClassResolver implements ResolverInterface
{
    use ResolvesClasses;

    public function __construct(
        protected string $rootNamespace
    ) {}

    public function resolve(string $class): string
    {
        $class = $this->normalizeClassPath($class);

        if (Str::startsWith($class, $this->rootNamespace)) {
            return $class;
        }

        $parts = $this->splitClassPath($class);

        return is_dir(app_path($parts['directory']))
            ? $this->rootNamespace.$parts['directory'].$parts['class']
            : $this->rootNamespace.$parts['class'];
    }

    public function resolveModel(string $model): string
    {
        $model = $this->normalizeClassPath($model);

        if (Str::startsWith($model, $this->rootNamespace)) {
            return $model;
        }

        return is_dir(app_path('Models'))
            ? $this->rootNamespace.'Models\\'.$model
            : $this->rootNamespace.$model;
    }
}
