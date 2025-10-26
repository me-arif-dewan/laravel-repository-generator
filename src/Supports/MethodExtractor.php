<?php

namespace MeArifDewan\RepositoryGenerator\Supports;

use ReflectionClass;
use ReflectionMethod;
use ReflectionType;

class MethodExtractor
{
    public function __construct(
        protected array &$useStatements
    ) {}

    public function extract(string $interfaceClass): string
    {
        $reflection = new ReflectionClass($interfaceClass);
        $methods = [];

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->isStatic() || $method->getName() === '__construct') {
                continue;
            }

            $methodName = $method->getName();
            $parameters = $this->getMethodParameters($method);
            $returnType = $this->getReturnType($method);

            $methodSignature = "    public function {$methodName}({$parameters}){$returnType}\n";
            $methodSignature .= "    {\n";
            $methodSignature .= "        // TODO: Implement {$methodName}() method.\n";
            $methodSignature .= "    }\n";

            $methods[] = $methodSignature;
        }

        return implode("\n", $methods);
    }

    protected function getMethodParameters(ReflectionMethod $method): string
    {
        $parameters = [];

        foreach ($method->getParameters() as $param) {
            $paramStr = '';

            if ($param->hasType()) {
                $type = $param->getType();
                if ($type instanceof \ReflectionUnionType) {
                    $paramStr .= implode('|', array_map(fn ($t) => $this->formatType($t), $type->getTypes()));
                } else {
                    $paramStr .= $this->formatType($type);
                }
                $paramStr .= ' ';
            }

            if ($param->isVariadic()) {
                $paramStr .= '...';
            }

            if ($param->isPassedByReference()) {
                $paramStr .= '&';
            }

            $paramStr .= '$'.$param->getName();

            if ($param->isDefaultValueAvailable()) {
                $default = $param->getDefaultValue();
                if (is_string($default)) {
                    $paramStr .= " = '{$default}'";
                } elseif (is_bool($default)) {
                    $paramStr .= $default ? ' = true' : ' = false';
                } elseif (is_null($default)) {
                    $paramStr .= ' = null';
                } elseif (is_array($default)) {
                    $paramStr .= ' = []';
                } else {
                    $paramStr .= " = {$default}";
                }
            }

            $parameters[] = $paramStr;
        }

        return implode(', ', $parameters);
    }

    protected function getReturnType(ReflectionMethod $method): string
    {
        if (! $method->hasReturnType()) {
            return '';
        }

        $returnType = $method->getReturnType();

        if ($returnType instanceof \ReflectionUnionType) {
            $types = array_map(fn ($t) => $this->formatType($t), $returnType->getTypes());

            return ': '.implode('|', $types);
        }

        return ': '.$this->formatType($returnType);
    }

    protected function formatType(ReflectionType $type): string
    {
        if ($type->isBuiltin()) {
            return $type->getName();
        }

        $name = $type->getName();
        $this->useStatements[$name] = $name;

        return class_basename($name);
    }
}
