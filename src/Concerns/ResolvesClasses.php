<?php

namespace MeArifDewan\RepositoryGenerator\Concerns;

trait ResolvesClasses
{
    /**
     * Get the root namespace.
     */
    protected function getRootNamespace(): string
    {
        return $this->rootNamespace ?? 'App\\';
    }

    /**
     * Split directory from class name.
     */
    protected function splitClassPath(string $class): array
    {
        if (! str_contains($class, '\\')) {
            return [
                'directory' => '',
                'class' => $class,
            ];
        }

        $pos = strrpos($class, '\\');

        return [
            'directory' => substr($class, 0, $pos + 1),
            'class' => substr($class, $pos + 1),
        ];
    }

    /**
     * Normalize class path.
     */
    protected function normalizeClassPath(string $class): string
    {
        $class = ltrim($class, '\\/');

        return str_replace('/', '\\', $class);
    }
}
