<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;

class ExtensionProcessor implements ProcessorInterface
{
    public function __construct(
        protected ClassResolver $resolver,
        protected array &$useStatements
    ) {}

    public function process(string $stub, array $context): string
    {
        $extends = '';

        if ($context['extends']) {
            $parentClass = $this->resolver->resolve($context['extends']);
            $extends = class_basename($parentClass);
            $this->useStatements[$parentClass] = $parentClass;
        }

        return str_replace('{{ extends }}', $extends ? ' extends '.$extends : '', $stub);
    }
}
