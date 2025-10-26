<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

class InterfaceNotFoundException extends RepositoryGeneratorException
{
    public static function forInterface(string $interface): static
    {
        return static::make("Interface [{$interface}] does not exist.");
    }

    public static function notAnInterface(string $class): static
    {
        return static::make("[{$class}] is not an interface.");
    }
}
