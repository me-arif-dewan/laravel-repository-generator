<?php

namespace MeArifDewan\RepositoryGenerator\Contracts;

interface ProcessorInterface
{
    /**
     * Process the stub with given context.
     */
    public function process(string $stub, array $context): string;
}
