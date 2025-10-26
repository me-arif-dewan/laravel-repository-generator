<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use Illuminate\Console\OutputStyle;
use MeArifDewan\RepositoryGenerator\Concerns\HandlesValidation;
use MeArifDewan\RepositoryGenerator\Contracts\ValidatorInterface;
use MeArifDewan\RepositoryGenerator\Exceptions\ClassNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\InterfaceNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\InvalidExtendsException;
use MeArifDewan\RepositoryGenerator\Exceptions\ModelNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\ValidationException;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;
use ReflectionClass;

class ContextValidator implements ValidatorInterface
{
    use HandlesValidation;

    public function __construct(
        protected ClassResolver $resolver,
        protected OutputStyle $output
    ) {}

    public function validate(mixed $context, ?callable $alreadyExists = null): bool
    {
        if ($alreadyExists && $alreadyExists() && ! $context['force']) {
            throw ValidationException::repositoryExists();
        }

        if ($context['extends']) {
            $this->validateExtends($context['extends']);
        }

        if ($context['model']) {
            $this->validateModel($context['model']);
        }

        if (! empty($context['interfaces'])) {
            $this->validateInterfaces($context['interfaces']);
        }

        return true;
    }

    protected function validateExtends(string $extends): void
    {
        if (str_contains($extends, ',')) {
            throw InvalidExtendsException::multipleInheritance();
        }

        $parentClass = $this->resolver->resolve($extends);

        if (! class_exists($parentClass)) {
            throw ClassNotFoundException::forClass($parentClass);
        }

        $reflection = new ReflectionClass($parentClass);
        if ($reflection->isInterface()) {
            throw InvalidExtendsException::cannotExtendInterface($parentClass);
        }
    }

    protected function validateModel(string $model): void
    {
        $modelClass = $this->resolver->resolveModel($model);

        if (! class_exists($modelClass)) {
            throw ModelNotFoundException::forModel($modelClass);
        }
    }

    protected function validateInterfaces(array $interfaces): void
    {
        foreach ($interfaces as $interface) {
            $interfaceClass = $this->resolver->resolve($interface);

            // Use interface_exists which properly checks for interfaces
            if (! interface_exists($interfaceClass, true)) {
                throw InterfaceNotFoundException::forInterface($interfaceClass);
            }
        }
    }
}
