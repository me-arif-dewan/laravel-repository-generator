<?php

namespace MeArifDewan\RepositoryGenerator\Concerns;

use MeArifDewan\RepositoryGenerator\Enums\ValidationType;
use MeArifDewan\RepositoryGenerator\Exceptions\ValidationException;

trait HandlesValidation
{
    /**
     * Ensure the value passes validation.
     *
     * @throws ValidationException
     */
    protected function ensureValid(bool $passes, ValidationType $type, string $value = ''): void
    {
        if (! $passes) {
            throw ValidationException::make($type->message($value));
        }
    }

    /**
     * Check if value is valid without throwing.
     */
    protected function isValid(bool $condition): bool
    {
        return $condition;
    }
}
