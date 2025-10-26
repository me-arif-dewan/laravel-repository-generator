<?php

namespace MeArifDewan\RepositoryGenerator\Services;

use Illuminate\Console\OutputStyle;
use Illuminate\Filesystem\Filesystem;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;

class BindingRegistrar
{
    public function __construct(
        protected ClassResolver $resolver,
        protected Filesystem $files,
        protected OutputStyle $output
    ) {}

    public function register(array $interfaces, string $repositoryClass): void
    {
        if (empty($interfaces)) {
            $this->output->warning('No interface specified. Skipping service provider binding.');

            return;
        }

        $providerPath = app_path('Providers/AppServiceProvider.php');

        if (! $this->files->exists($providerPath)) {
            $this->output->error('AppServiceProvider not found.');

            return;
        }

        $providerContent = $this->files->get($providerPath);
        $repositoryName = class_basename($repositoryClass);

        $bindings = $this->collectBindings($interfaces, $repositoryClass, $repositoryName, $providerContent);

        if (empty($bindings)) {
            return;
        }

        $providerContent = $this->addUseStatements($bindings, $providerContent);
        $providerContent = $this->addBindings($bindings, $providerContent);

        $this->files->put($providerPath, $providerContent);

        foreach ($bindings as $binding) {
            $this->output->info("Binding registered: {$binding['interfaceName']} -> {$binding['repositoryName']}");
        }
    }

    protected function collectBindings(array $interfaces, string $repositoryClass, string $repositoryName, string $providerContent): array
    {
        $bindings = [];

        foreach ($interfaces as $interface) {
            $interfaceClass = $this->resolver->resolve($interface);
            $interfaceName = class_basename($interfaceClass);

            $binding = "\$this->app->bind({$interfaceName}::class, {$repositoryName}::class);";

            if (str_contains($providerContent, $binding)) {
                $this->output->info("Binding for [{$interfaceName}] already exists.");

                continue;
            }

            $bindings[] = [
                'interface' => $interfaceClass,
                'repository' => $repositoryClass,
                'interfaceName' => $interfaceName,
                'repositoryName' => $repositoryName,
                'binding' => $binding,
            ];
        }

        return $bindings;
    }

    protected function addUseStatements(array $bindings, string $content): string
    {
        $useStatements = [];

        foreach ($bindings as $binding) {
            $interfaceUse = "use {$binding['interface']};";
            if (! str_contains($content, $interfaceUse)) {
                $useStatements[] = $interfaceUse;
            }

            $repositoryUse = "use {$binding['repository']};";
            if (! str_contains($content, $repositoryUse)) {
                $useStatements[] = $repositoryUse;
            }
        }

        if (empty($useStatements)) {
            return $content;
        }

        $useStatementsStr = implode("\n", $useStatements);

        preg_match_all('/^use .+;$/m', $content, $matches, PREG_OFFSET_CAPTURE);

        if (! empty($matches[0])) {
            $lastUse = end($matches[0]);
            $position = $lastUse[1] + strlen($lastUse[0]);

            return substr_replace($content, "\n".$useStatementsStr, $position, 0);
        }

        return preg_replace(
            '/(namespace .+;)/',
            "$1\n\n".$useStatementsStr,
            $content,
            1
        );
    }

    protected function addBindings(array $bindings, string $content): string
    {
        $bindingCode = "\n";
        foreach ($bindings as $binding) {
            $bindingCode .= "        {$binding['binding']}\n";
        }

        if (preg_match('/public function register\(\).*?\{/s', $content, $matches, PREG_OFFSET_CAPTURE)) {
            $position = $matches[0][1] + strlen($matches[0][0]);

            return substr_replace($content, $bindingCode, $position, 0);
        }

        $registerMethod = "\n    /**\n";
        $registerMethod .= "     * Register any application services.\n";
        $registerMethod .= "     */\n";
        $registerMethod .= "    public function register(): void\n";
        $registerMethod .= '    {'.$bindingCode;
        $registerMethod .= "    }\n";

        if (preg_match('/public function boot\(\)/', $content)) {
            return preg_replace(
                '/(public function boot\(\))/',
                $registerMethod."\n    $1",
                $content,
                1
            );
        }

        return preg_replace(
            '/(\n}\s*$)/',
            $registerMethod.'$1',
            $content,
            1
        );
    }
}
