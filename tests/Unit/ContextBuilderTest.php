<?php

namespace MeArifDewan\RepositoryGenerator\Tests\Unit;

use MeArifDewan\RepositoryGenerator\Services\ContextBuilder;

test('it builds context with single interface', function () {
    $builder = new ContextBuilder;
    $options = [
        'interface' => 'UserInterface',
        'extends' => null,
        'model' => 'User',
        'force' => false,
    ];

    $context = $builder->build($options, 'App\\Repositories\\UserRepository', '/path/to/file');

    expect($context)
        ->toHaveKey('name')
        ->toHaveKey('path')
        ->toHaveKey('interfaces')
        ->and($context['interfaces'])->toHaveCount(1)
        ->and($context['interfaces'][0])->toBe('UserInterface')
        ->and($context['model'])->toBe('User');
});

test('it builds context with multiple interfaces', function () {
    $builder = new ContextBuilder;
    $options = [
        'interface' => 'UserInterface,PaymentInterface',
        'extends' => null,
        'model' => null,
        'force' => false,
    ];

    $context = $builder->build($options, 'App\\Repositories\\UserRepository', '/path/to/file');

    expect($context['interfaces'])
        ->toHaveCount(2)
        ->and($context['interfaces'][0])->toBe('UserInterface')
        ->and($context['interfaces'][1])->toBe('PaymentInterface');
});

test('it handles empty interface option', function () {
    $builder = new ContextBuilder;
    $options = [
        'interface' => null,
        'extends' => 'BaseRepository',
        'model' => null,
        'force' => true,
    ];

    $context = $builder->build($options, 'App\\Repositories\\UserRepository', '/path/to/file');

    expect($context['interfaces'])->toBeEmpty()
        ->and($context['extends'])->toBe('BaseRepository')
        ->and($context['force'])->toBeTrue();
});
