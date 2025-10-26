<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

class ValidationException extends RepositoryGeneratorException
{
    public static function repositoryExists(): static
    {
        return static::make('Repository already exists. Use --force to overwrite.');
    }
}
