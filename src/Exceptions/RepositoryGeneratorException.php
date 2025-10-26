<?php

namespace MeArifDewan\RepositoryGenerator\Exceptions;

use Exception;

class RepositoryGeneratorException extends Exception
{
    public static function make(string $message): static
    {
        return new static($message);
    }
}
