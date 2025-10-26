<?php

namespace MeArifDewan\RepositoryGenerator\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Console\OutputStyle;
use Illuminate\Pipeline\Pipeline;
use MeArifDewan\RepositoryGenerator\Concerns\FormatsOutput;
use MeArifDewan\RepositoryGenerator\Enums\ProcessorType;
use MeArifDewan\RepositoryGenerator\Exceptions\ClassNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\InterfaceNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\InvalidExtendsException;
use MeArifDewan\RepositoryGenerator\Exceptions\ModelNotFoundException;
use MeArifDewan\RepositoryGenerator\Exceptions\RepositoryGeneratorException;
use MeArifDewan\RepositoryGenerator\Exceptions\ValidationException;
use MeArifDewan\RepositoryGenerator\Services\BindingRegistrar;
use MeArifDewan\RepositoryGenerator\Services\ClassNameProcessor;
use MeArifDewan\RepositoryGenerator\Services\ContextBuilder;
use MeArifDewan\RepositoryGenerator\Services\ContextValidator;
use MeArifDewan\RepositoryGenerator\Services\ExtensionProcessor;
use MeArifDewan\RepositoryGenerator\Services\InterfaceProcessor;
use MeArifDewan\RepositoryGenerator\Services\ModelProcessor;
use MeArifDewan\RepositoryGenerator\Services\NamespaceProcessor;
use MeArifDewan\RepositoryGenerator\Services\UseStatementProcessor;
use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;
use MeArifDewan\RepositoryGenerator\Supports\MethodExtractor;
use MeArifDewan\RepositoryGenerator\Supports\UseStatementGenerator;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'make:repository')]
class RepositoryMakeCommand extends GeneratorCommand
{
    use FormatsOutput;

    protected $name = 'make:repository';

    protected $description = 'Create a new repository class';

    protected $type = 'Repository';

    protected array $useStatements = [];

    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        parent::initialize($input, $output);
        $this->output = new OutputStyle($input, $output);
    }

    public function handle(): ?bool
    {
        $this->useStatements = [];

        try {
            $result = $this->createRepository();

            if ($result && $this->option('bind')) {
                $this->registerBinding();
            }

            return null;
        } catch (RepositoryGeneratorException $e) {
            $this->components->error($e->getMessage());

            return false;
        } catch (\Exception $e) {
            $this->components->error('An unexpected error occurred: '.$e->getMessage());

            return false;
        }
    }

    /**
     * @throws InterfaceNotFoundException
     * @throws ClassNotFoundException
     * @throws InvalidExtendsException
     * @throws ValidationException
     * @throws ModelNotFoundException
     */
    protected function createRepository(): bool
    {
        $contextBuilder = new ContextBuilder;
        $context = $contextBuilder->build(
            $this->options(),
            $this->qualifyClass($this->getNameInput()),
            $this->getPath($this->qualifyClass($this->getNameInput()))
        );

        $resolver = new ClassResolver($this->rootNamespace());
        $validator = new ContextValidator($resolver, $this->output);

        $validator->validate($context, fn () => $this->alreadyExists($this->getNameInput()));

        $this->makeDirectory($context['path']);

        $stub = $this->buildStub($context, $resolver);

        $this->files->put($context['path'], $stub);
        $this->components->info($this->formatSuccess($this->type, $context['path']));

        return true;
    }

    protected function buildStub(array $context, ClassResolver $resolver): string
    {
        $methodExtractor = new MethodExtractor($this->useStatements);
        $useStatementGenerator = new UseStatementGenerator;

        $processors = [
            ProcessorType::EXTENDS->value => new ExtensionProcessor($resolver, $this->useStatements),
            ProcessorType::INTERFACE->value => new InterfaceProcessor($resolver, $methodExtractor, $this->useStatements),
            ProcessorType::MODEL->value => new ModelProcessor($resolver, $this->useStatements),
            ProcessorType::USE_STATEMENT->value => new UseStatementProcessor($useStatementGenerator, $this->useStatements),
            ProcessorType::NAMESPACE->value => new NamespaceProcessor,
            ProcessorType::CLASS_NAME->value => new ClassNameProcessor,
        ];

        return app(Pipeline::class)
            ->send($this->files->get($this->getStub()))
            ->through(array_map(
                fn ($processor, $type) => fn ($stub, $next) => $next($processor->process($stub, $context)),
                $processors,
                array_keys($processors)
            ))
            ->thenReturn();
    }

    protected function registerBinding(): void
    {
        $interfaces = $this->option('interface')
            ? array_map('trim', explode(',', $this->option('interface')))
            : [];

        $resolver = new ClassResolver($this->rootNamespace());
        $registrar = new BindingRegistrar($resolver, $this->files, $this->output);

        $registrar->register($interfaces, $this->qualifyClass($this->getNameInput()));
    }

    protected function getDefaultNamespace($rootNamespace): string
    {
        return $rootNamespace.'\\Repositories';
    }

    protected function getStub(): string
    {
        $publishedStub = base_path('stubs/repository.stub');

        if (file_exists($publishedStub)) {
            return $publishedStub;
        }

        return __DIR__.'/../../stubs/repository.stub';
    }

    protected function getOptions(): array
    {
        return [
            ['interface', 'i', InputOption::VALUE_OPTIONAL, 'Generate repository implementing the given interface(s). Separate multiple interfaces with commas'],
            ['extends', 'e', InputOption::VALUE_OPTIONAL, 'Generate repository extending the given class'],
            ['model', 'm', InputOption::VALUE_OPTIONAL, 'Inject the given model into the repository constructor'],
            ['bind', 'b', InputOption::VALUE_NONE, 'Automatically register the repository binding in AppServiceProvider'],
            ['force', 'f', InputOption::VALUE_NONE, 'Create the class even if the repository already exists'],
        ];
    }
}
