<?php

namespace MeArifDewan\RepositoryGenerator\Services;

class ContextBuilder
{
    public function build(array $options, string $name, string $path): array
    {
        $interfaces = $options['interface']
            ? array_map('trim', explode(',', $options['interface']))
            : [];

        return [
            'name' => $name,
            'path' => $path,
            'extends' => $options['extends'] ?? null,
            'model' => $options['model'] ?? null,
            'interfaces' => $interfaces,
            'force' => $options['force'] ?? false,
        ];
    }
}
