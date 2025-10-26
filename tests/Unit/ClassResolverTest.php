<?php

namespace MeArifDewan\RepositoryGenerator\Tests\Unit;

use MeArifDewan\RepositoryGenerator\Supports\ClassResolver;
use MeArifDewan\RepositoryGenerator\Tests\TestCase;

class ClassResolverTest extends TestCase
{
    public function it_resolves_simple_class_name(): void
    {
        $resolver = new ClassResolver('App\\');
        $result = $resolver->resolve('UserRepository');

        $this->assertEquals('App\\UserRepository', $result);
    }

    public function it_resolves_nested_class_name(): void
    {
        $resolver = new ClassResolver('App\\');
        $result = $resolver->resolve('Repositories/UserRepository');

        $this->assertStringContainsString('UserRepository', $result);
    }

    public function it_resolves_model_class(): void
    {
        $resolver = new ClassResolver('App\\');
        $result = $resolver->resolveModel('User');

        $this->assertEquals('App\\Models\\User', $result);
    }
}
