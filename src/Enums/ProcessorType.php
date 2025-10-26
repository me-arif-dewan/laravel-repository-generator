<?php

namespace MeArifDewan\RepositoryGenerator\Enums;

enum ProcessorType: string
{
    case EXTENDS = 'extends';
    case INTERFACE = 'interface';
    case MODEL = 'model';
    case USE_STATEMENT = 'use_statement';
    case NAMESPACE = 'namespace';
    case CLASS_NAME = 'class_name';

    public function label(): string
    {
        return match ($this) {
            self::EXTENDS => 'Extension Processor',
            self::INTERFACE => 'Interface Processor',
            self::MODEL => 'Model Processor',
            self::USE_STATEMENT => 'Use Statement Processor',
            self::NAMESPACE => 'Namespace Processor',
            self::CLASS_NAME => 'Class Name Processor',
        };
    }
}
