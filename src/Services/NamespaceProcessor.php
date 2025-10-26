<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;

class NamespaceProcessor implements ProcessorInterface
{
    public function process(string $stub, array $context): string
    {
        $namespace = $context['name'];
        $namespace = substr($namespace, 0, strrpos($namespace, '\\'));

        return str_replace('{{ namespace }}', $namespace, $stub);
    }
}
