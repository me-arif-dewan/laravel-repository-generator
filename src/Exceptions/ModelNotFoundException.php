<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

class ModelNotFoundException extends RepositoryGeneratorException
{
    public static function forModel(string $model): static
    {
        return static::make("Model [{$model}] does not exist.");
    }
}
