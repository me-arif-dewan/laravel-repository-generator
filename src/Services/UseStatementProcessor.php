<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use MeArifDewan\RepositoryGenerator\Contracts\ProcessorInterface;
use MeArifDewan\RepositoryGenerator\Supports\UseStatementGenerator;

class UseStatementProcessor implements ProcessorInterface
{
    public function __construct(
        protected UseStatementGenerator $generator,
        protected array &$useStatements
    ) {}

    public function process(string $stub, array $context): string
    {
        $useStatements = $this->generator->generate($this->useStatements);

        return str_replace('{{ use }}', $useStatements, $stub);
    }
}
