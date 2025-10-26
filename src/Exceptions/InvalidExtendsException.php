<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

class InvalidExtendsException extends RepositoryGeneratorException
{
    public static function multipleInheritance(): static
    {
        return static::make('PHP does not support multiple inheritance. You can only extend one class.');
    }

    public static function cannotExtendInterface(string $class): static
    {
        return static::make("[{$class}] is an interface. Use --interface instead of --extends.");
    }
}
