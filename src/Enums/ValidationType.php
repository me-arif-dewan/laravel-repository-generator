<?php

namespace MeArifDewan\RepositoryGenerator\Enums;

enum ValidationType: string
{
    case EXISTS = 'exists';
    case INTERFACE = 'interface';
    case MODEL = 'model';
    case EXTENDS = 'extends';
    case FORCE = 'force';

    public function message(string $value = ''): string
    {
        return match ($this) {
            self::EXISTS => 'Repository already exists.',
            self::INTERFACE => "Interface [{$value}] validation failed.",
            self::MODEL => "Model [{$value}] validation failed.",
            self::EXTENDS => "Extension validation failed for [{$value}].",
            self::FORCE => 'Force flag validation failed.',
        };
    }
}
