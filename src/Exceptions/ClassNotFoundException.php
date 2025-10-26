<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

class ClassNotFoundException extends RepositoryGeneratorException
{
    public static function forClass(string $class): static
    {
        return static::make("Class [{$class}] does not exist.");
    }
}
