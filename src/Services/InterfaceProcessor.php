<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;
use MeArifDewan\RepositoryGenerator\Supports\MethodExtractor;

class InterfaceProcessor implements ProcessorInterface
{
    public function __construct(
        protected ClassResolver $resolver,
        protected MethodExtractor $methodExtractor,
        protected array &$useStatements
    ) {}

    public function process(string $stub, array $context): string
    {
        $implements = '';
        $methods = '';

        if (! empty($context['interfaces'])) {
            $implementsList = [];

            foreach ($context['interfaces'] as $interface) {
                $interfaceClass = $this->resolver->resolve($interface);
                $implementsList[] = class_basename($interfaceClass);
                $this->useStatements[$interfaceClass] = $interfaceClass;

                $methods .= $this->methodExtractor->extract($interfaceClass);
                if ($methods && ! str_ends_with($methods, "\n")) {
                    $methods .= "\n";
                }
            }

            $implements = implode(', ', $implementsList);
        }

        $stub = str_replace('{{ implements }}', $implements ? ' implements '.$implements : '', $stub);
        $stub = str_replace('{{ methods }}', trim($methods), $stub);

        return $stub;
    }
}
