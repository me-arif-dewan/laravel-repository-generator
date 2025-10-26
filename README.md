# Laravel Repository Generator

[![Latest Version on Packagist](https://img.shields.io/packagist/v/me-arif-dewan/laravel-repository-generator.svg?style=flat-square)](https://packagist.org/packages/me-arif-dewan/laravel-repository-generator)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/me-arif-dewan/laravel-repository-generator/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/me-arif-dewan/laravel-repository-generator/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/me-arif-dewan/laravel-repository-generator/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/me-arif-dewan/laravel-repository-generator/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/me-arif-dewan/laravel-repository-generator.svg?style=flat-square)](https://packagist.org/packages/me-arif-dewan/laravel-repository-generator)
[![codecov](https://codecov.io/gh/me-arif-dewan/laravel-repository-generator/branch/main/graph/badge.svg)](https://codecov.io/gh/me-arif-dewan/laravel-repository-generator)

![Laravel Repository Generator](./banner_preview.png)

A powerful, type-safe repository pattern generator for Laravel applications with advanced features including interface implementation, model injection, and automatic service provider binding.

## Features

- **Multiple Interface Implementation** - Implement multiple interfaces with automatic method stub generation
- **Class Extension** - Extend base repository classes with validation
- **Model Dependency Injection** - Auto-inject Eloquent models via constructor
- **Auto-Binding** - Automatically register bindings in service providers
- **Smart Type Resolution** - Intelligent type hint resolution and use statement generation
- **Pipeline Architecture** - Clean, maintainable code using Laravel Pipeline
- **Comprehensive Validation** - Robust error handling with custom exceptions
- **Fully Tested** - 100% test coverage with Pest

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x

## Installation

Install the package via Composer:
```bash
composer require me-arif-dewan/laravel-repository-generator --dev
```

## Quick Start

### Basic Repository
```bash
php artisan make:repository UserRepository
```

Generates:
```php
<?php

namespace App\Repositories;

class UserRepository
{
}
```

### With Model Injection
```bash
php artisan make:repository UserRepository --model=User
```

Generates:
```php
<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(
        protected User $model
    ) {}
}
```

### With Interface Implementation
```bash
php artisan make:repository UserRepository --interface=UserRepositoryInterface
```

Generates:
```php
<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryInterface;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function find(int $id): ?User
    {
        // TODO: Implement find() method.
    }

    public function all(): Collection
    {
        // TODO: Implement all() method.
    }
}
```

### Complete Example
```bash
php artisan make:repository UserRepository \
  --model=User \
  --extends=Repositories/BaseRepository \
  --interface=UserInterface,PaymentInterface \
  --bind \
  --force
```

Generates:
```php
<?php

namespace App\Repositories;

use App\Models\User;
use App\PaymentInterface;
use App\Repositories\BaseRepository;
use App\UserInterface;

class UserRepository extends BaseRepository implements UserInterface, PaymentInterface
{
    /**
     * Create a new repository instance.
     */
    public function __construct(
        protected User $model
    ) {}

    public function find(int $id): ?User
    {
        // TODO: Implement find() method.
    }

    public function processPayment(array $data): bool
    {
        // TODO: Implement processPayment() method.
    }
}
```

**And automatically updates** `app/Providers/AppServiceProvider.php`:
```php
public function register(): void
{
    $this->app->bind(UserInterface::class, UserRepository::class);
    $this->app->bind(PaymentInterface::class, UserRepository::class);
}
```

## Available Options

| Option | Short | Description |
|--------|-------|-------------|
| `--interface` | `-i` | Implement interface(s), comma-separated |
| `--extends` | `-e` | Extend parent class |
| `--model` | `-m` | Inject model dependency |
| `--bind` | `-b` | Auto-register bindings |
| `--force` | `-f` | Overwrite existing file |

## Advanced Usage

### Multiple Interfaces
```bash
php artisan make:repository PaymentRepository \
  --interface=PaymentInterface,LoggableInterface,AuditableInterface
```

### Nested Namespaces
```bash
php artisan make:repository UserRepository \
  --interface=Contracts/User/UserRepositoryInterface \
  --extends=Domain/Repositories/BaseRepository
```

### Custom Stub

Publish the stub for customization:
```bash
php artisan vendor:publish --tag="laravel-repository-generator-stubs"
```

Edit `stubs/repository.stub` to match your preferences.

## Testing
```bash
# Run tests
composer test

# Run tests with coverage
composer test-coverage

# Run static analysis
composer analyse

# Fix code style
composer format
```

## Error Handling

The package provides comprehensive error messages:
```bash
# Multiple inheritance
php artisan make:repository UserRepository --extends=Base,Another
# Error: PHP does not support multiple inheritance. You can only extend one class.

# Non-existent interface
php artisan make:repository UserRepository --interface=NonExistent
# Error: Interface [App\NonExistent] does not exist.

# Extending an interface
php artisan make:repository UserRepository --extends=UserInterface
# Error: [App\UserInterface] is an interface. Use --interface instead of --extends.
```

## Architecture

### Clean Architecture
```
src/
├── Commands/          → Artisan commands
├── Services/          → Business logic
├── Support/           → Utility classes
├── Contracts/         → Interfaces
├── Exceptions/        → Custom exceptions
├── Enums/             → Enumerations
└── Concerns/          → Reusable traits
```
## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security

If you discover any security-related issues, please email cseknowledge@gmail.com instead of using the issue tracker.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## Credits

- [Md. Arif Dewan](https://github.com/me-arif-dewan)
- [All Contributors](../../contributors)

## Acknowledgments

Built with [Spatie's Package Skeleton](https://github.com/spatie/package-skeleton-laravel)
