<?php

namespace MeArifDewan\RepositoryGenerator\Contracts;

interface ResolverInterface
{
    /**
     * Resolve the class name to fully qualified namespace.
     *
     * @throws ResolverInterface
     */
    public function resolve(string $class): string;
}
