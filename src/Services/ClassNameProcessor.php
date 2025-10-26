<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;

class ClassNameProcessor implements ProcessorInterface
{
    public function process(string $stub, array $context): string
    {
        $className = class_basename($context['name']);

        return str_replace('{{ class }}', $className, $stub);
    }
}
