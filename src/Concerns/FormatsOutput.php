<?php

namespace MeArifDewan\RepositoryGenerator\Concerns;

trait FormatsOutput
{
    /**
     * Format success message.
     */
    protected function formatSuccess(string $type, string $path): string
    {
        return "{$type} [{$path}] created successfully.";
    }

    /**
     * Format error message.
     */
    protected function formatError(string $message): string
    {
        return "Error: {$message}";
    }

    /**
     * Format warning message.
     */
    protected function formatWarning(string $message): string
    {
        return "Warning: {$message}";
    }

    /**
     * Format info message.
     */
    protected function formatInfo(string $message): string
    {
        return "Info: {$message}";
    }
}
