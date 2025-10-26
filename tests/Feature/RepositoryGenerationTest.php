<?php

namespace MeArifDewan\RepositoryGenerator\Tests\Feature;

use Illuminate\Support\Facades\File;

beforeEach(function () {
    // Create Repositories directory if it doesn't exist
    if (! File::isDirectory(app_path('Repositories'))) {
        File::makeDirectory(app_path('Repositories'), 0755, true);
    }
});

afterEach(function () {
    // Clean up generated files
    $files = [
        app_path('Repositories/TestRepository.php'),
        app_path('Repositories/UserRepository.php'),
        app_path('UserRepositoryInterface.php'),
        app_path('UserInterface.php'),
        app_path('PaymentInterface.php'),
        app_path('TestInterface.php'),
    ];

    foreach ($files as $file) {
        if (File::exists($file)) {
            File::delete($file);
        }
    }

    // Remove directory if empty
    if (File::isDirectory(app_path('Repositories'))) {
        $remainingFiles = File::files(app_path('Repositories'));
        if (empty($remainingFiles)) {
            File::deleteDirectory(app_path('Repositories'));
        }
    }
});

test('it generates basic repository', function () {
    $this->artisan('make:repository', ['name' => 'TestRepository'])
        ->assertExitCode(0);

    expect(app_path('Repositories/TestRepository.php'))->toBeFile();

    $content = File::get(app_path('Repositories/TestRepository.php'));
    expect($content)
        ->toContain('namespace App\\Repositories;')
        ->toContain('class TestRepository');
});

test('it overwrites with force flag', function () {
    // Create repository first time
    $this->artisan('make:repository', ['name' => 'TestRepository'])
        ->assertExitCode(0);

    $firstContent = File::get(app_path('Repositories/TestRepository.php'));

    // Add some text to the file
    File::put(app_path('Repositories/TestRepository.php'), $firstContent."\n// Modified");

    // Create again with force flag
    $this->artisan('make:repository', ['name' => 'TestRepository', '--force' => true])
        ->assertExitCode(0);

    $secondContent = File::get(app_path('Repositories/TestRepository.php'));

    // Should not contain the modification
    expect($secondContent)->not->toContain('// Modified');
});

test('it generates repository with model injection', function () {
    // Create a real model file
    File::ensureDirectoryExists(app_path('Models'));
    File::put(app_path('Models/User.php'), '<?php namespace App\Models; class User {}');

    // Load the class
    require_once app_path('Models/User.php');

    $this->artisan('make:repository', [
        'name' => 'UserRepository',
        '--model' => 'User',
    ])->assertExitCode(0);

    $content = File::get(app_path('Repositories/UserRepository.php'));

    expect($content)
        ->toContain('use App\\Models\\User;')
        ->toContain('protected User $model')
        ->toContain('public function __construct');

    // Cleanup
    File::delete(app_path('Models/User.php'));
    if (File::isDirectory(app_path('Models')) && empty(File::files(app_path('Models')))) {
        File::deleteDirectory(app_path('Models'));
    }
});

test('it generates repository with interface', function () {
    // Create a real interface file
    $interfaceContent = <<<'PHP'
 <?php
 namespace App;

 interface UserRepositoryInterface
 {
    public function find(int $id);
    public function all();
 }
 PHP;

    File::put(app_path('UserRepositoryInterface.php'), $interfaceContent);
    require_once app_path('UserRepositoryInterface.php');

    $this->artisan('make:repository', [
        'name' => 'UserRepository',
        '--interface' => 'UserRepositoryInterface',
    ])->assertExitCode(0);

    $content = File::get(app_path('Repositories/UserRepository.php'));

    expect($content)
        ->toContain('implements UserRepositoryInterface')
        ->toContain('public function find')
        ->toContain('public function all');
});

test('it generates repository with multiple interfaces', function () {
    // Create real interface files
    $userInterfaceContent = <<<'PHP'
 <?php
 namespace App;

 interface UserInterface
 {
    public function find(int $id);
 }
 PHP;

    $paymentInterfaceContent = <<<'PHP'
 <?php
 namespace App;

 interface PaymentInterface
 {
    public function processPayment(array $data);
 }
 PHP;

    File::put(app_path('UserInterface.php'), $userInterfaceContent);
    File::put(app_path('PaymentInterface.php'), $paymentInterfaceContent);

    require_once app_path('UserInterface.php');
    require_once app_path('PaymentInterface.php');

    $this->artisan('make:repository', [
        'name' => 'UserRepository',
        '--interface' => 'UserInterface,PaymentInterface',
    ])->assertExitCode(0);

    $content = File::get(app_path('Repositories/UserRepository.php'));

    expect($content)
        ->toContain('implements UserInterface, PaymentInterface')
        ->toContain('public function find')
        ->toContain('public function processPayment');
});
