<?php

namespace MeArifDewan\RepositoryGenerator\Contracts;

interface ValidatorInterface
{
    /**
     * Validate the given value.
     *
     * @throws ValidatorInterface
     */
    public function validate(mixed $value): bool;
}
