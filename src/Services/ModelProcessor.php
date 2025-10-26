<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;

class ModelProcessor implements ProcessorInterface
{
    public function __construct(
        protected ClassResolver $resolver,
        protected array &$useStatements
    ) {}

    public function process(string $stub, array $context): string
    {
        $constructor = '';

        if ($context['model']) {
            $modelClass = $this->resolver->resolveModel($context['model']);
            $modelName = class_basename($modelClass);
            $this->useStatements[$modelClass] = $modelClass;

            $constructor = "    /**\n";
            $constructor .= "     * Create a new repository instance.\n";
            $constructor .= "     */\n";
            $constructor .= "    public function __construct(\n";
            $constructor .= "        protected {$modelName} \$model\n";
            $constructor .= "    ) {}\n";
        }

        return str_replace('{{ constructor }}', $constructor, $stub);
    }
}
