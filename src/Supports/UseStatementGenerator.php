<?php

namespace MeArifDewan\RepositoryGenerator\Supports;

class UseStatementGenerator
{
    public function generate(array $useStatements): string
    {
        if (empty($useStatements)) {
            return '';
        }

        $uses = array_values($useStatements);
        sort($uses);

        $statements = array_map(function ($class) {
            return "use {$class};";
        }, $uses);

        return implode("\n", $statements);
    }
}
