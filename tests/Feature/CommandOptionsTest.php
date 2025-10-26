<?php

namespace MeArifDewan\RepositoryGenerator\Tests\Feature;

use Illuminate\Support\Facades\File;

afterEach(function () {
    // Cleanup
    $files = [
        app_path('Repositories/TestRepository.php'),
        app_path('TestInterface.php'),
        app_path('Models/Test.php'),
    ];

    foreach ($files as $file) {
        if (File::exists($file)) {
            File::delete($file);
        }
    }

    if (File::isDirectory(app_path('Repositories'))) {
        $remainingFiles = File::files(app_path('Repositories'));
        if (empty($remainingFiles)) {
            File::deleteDirectory(app_path('Repositories'));
        }
    }

    if (File::isDirectory(app_path('Models'))) {
        $remainingFiles = File::files(app_path('Models'));
        if (empty($remainingFiles)) {
            File::deleteDirectory(app_path('Models'));
        }
    }
});

test('it accepts short interface option', function () {
    // Create a real interface file
    $interfaceContent = <<<'PHP'
 <?php
 namespace App;

 interface TestInterface
 {
    public function test();
 }
 PHP;

    File::put(app_path('TestInterface.php'), $interfaceContent);
    require_once app_path('TestInterface.php');

    $this->artisan('make:repository', [
        'name' => 'TestRepository',
        '-i' => 'TestInterface',
    ])->assertExitCode(0);

    $content = File::get(app_path('Repositories/TestRepository.php'));
    expect($content)->toContain('implements TestInterface');
});

test('it accepts short model option', function () {
    // Create a real model file
    File::ensureDirectoryExists(app_path('Models'));
    File::put(app_path('Models/Test.php'), '<?php namespace App\Models; class Test {}');
    require_once app_path('Models/Test.php');

    $this->artisan('make:repository', [
        'name' => 'TestRepository',
        '-m' => 'Test',
    ])->assertExitCode(0);

    $content = File::get(app_path('Repositories/TestRepository.php'));
    expect($content)->toContain('protected Test $model');
});

test('it accepts short force option', function () {
    $this->artisan('make:repository', ['name' => 'TestRepository'])
        ->assertExitCode(0);

    $this->artisan('make:repository', [
        'name' => 'TestRepository',
        '-f' => true,
    ])->assertExitCode(0);

    expect(app_path('Repositories/TestRepository.php'))->toBeFile();
});
