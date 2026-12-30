# LEI generator and validator for Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/k2oumais/lei.svg?style=flat-square)](https://packagist.org/packages/k2oumais/lei)
[![Total Downloads](https://img.shields.io/packagist/dt/k2oumais/lei.svg?style=flat-square)](https://packagist.org/packages/k2oumais/lei)
[![Tests](https://github.com/K2ouMais/lei/actions/workflows/run-tests.yml/badge.svg?branch=main)](https://github.com/K2ouMais/lei/actions/workflows/run-tests.yml)
[![Quality](https://github.com/K2ouMais/lei/actions/workflows/quality.yml/badge.svg?branch=main)](https://github.com/K2ouMais/lei/actions/workflows/quality.yml)
[![License](https://img.shields.io/packagist/l/k2oumais/lei.svg?style=flat-square)](https://packagist.org/packages/k2oumais/lei)

Generate and validate Legal Entity Identifiers (LEIs) in Laravel. The package works completely offline and implements the ISO 17442 mod 97-10 checksum algorithm.

## Requirements

- PHP 8.3 or higher
- Laravel 12 or Laravel 13

The package has no database requirements and does not need the BCMath extension.

| PHP | Laravel 12 | Laravel 13 |
| --- | :---------: | :---------: |
| 8.3 | ✓ | ✓ |
| 8.4 | ✓ | ✓ |
| 8.5 | ✓ | ✓ |
| 8.6 | – | ✓ |

The combinations above are covered by CI. PHP 8.6 is currently tested against
Laravel 13 because the testing tooling used by this package does not support
Laravel 12 on PHP 8.6 yet.

Projects on PHP 7.4–8.2 or Laravel 10/11 can continue using the `1.0.x` line.
See [UPGRADING](UPGRADING.md) when moving to 2.0.

## Installation

Install the package with Composer:

```bash
composer require k2oumais/lei
```

Laravel discovers the service provider and the `Lei` facade automatically.

To publish the configuration file:

```bash
php artisan vendor:publish --tag="lei-config"
```

## Configuration

The published `config/lei.php` file contains:

```php
return [
    /*
    |--------------------------------------------------------------------------
    | LEI Prefix
    |--------------------------------------------------------------------------
    |
    | This is the Local Operating Unit (LOU) code.
    |
    */

    'lou_code' => env('LEI_LOU_CODE', '1234'),

    /*
    |--------------------------------------------------------------------------
    | LEI Reserved
    |--------------------------------------------------------------------------
    |
    | This is the reserved value of an LEI.
    |
    */

    'reserved' => env('LEI_RESERVED_VALUE', '00'),
];
```

The LOU code must contain exactly 4 alphanumeric characters and the reserved
value exactly 2 alphanumeric characters. Invalid configuration values throw an
`InvalidArgumentException` when generating an LEI.

## Usage

### Using the class directly

```php
use K2ouMais\Lei\Lei;

$lei = new Lei();

// Generate a valid LEI
$generatedLei = $lei->generate(); // e.g. 123400V9I8UWAKBIWH79

// Validate an LEI
$isValid = $lei->validate($generatedLei);                // true
$isValid = $lei->validate('529900T8BM49AURSDO55');       // true
$isValid = $lei->validate('529900T8BM49AURSDO56');       // false
```

### Using the facade

```php
use K2ouMais\Lei\Facades\Lei;

$generatedLei = Lei::generate();

$isValid = Lei::validate('529900T8BM49AURSDO55'); // true
```

### Using the validation rule

Use `LeiRule` in a Laravel validator or form request:

```php
use Illuminate\Support\Facades\Validator;
use K2ouMais\Lei\Rules\LeiRule;

$validator = Validator::make($request->all(), [
    'lei' => ['required', 'string', new LeiRule()],
]);
```

The package also registers a `lei` rule alias:

```php
'lei' => ['required', 'string', 'lei'],
```

Both accept valid LEIs case-insensitively and fail with
`The :attribute must be a valid LEI.` otherwise.

### Validation rules

`validate()` checks the following:

- The value is exactly 20 characters long.
- Every character is an ASCII letter or digit.
- The ISO 17442 mod 97-10 checksum is valid.

Lowercase LEIs are accepted and validated case-insensitively. Invalid input
returns `false`; it never throws an exception.

Validation is performed offline. `validate()` only checks the LEI format and
the ISO 17442 checksum; it does not verify whether an LEI exists, is active, or
is registered in the GLEIF database. Likewise, `generate()` creates a
structurally valid LEI for testing or development purposes but does not register
it with a LOU or GLEIF.

## LEI structure

An LEI consists of 20 characters:

```text
1234 00 V9I8UWAKBIWH 79
└──┬─┘ └┬┘ └────┬────┘ └┬┘
   │    │       │       └── check digits (2)
   │    │       └────────── entity identification (12)
   │    └────────────────── reserved value (2)
   └─────────────────────── LOU code (4)
```

The generator creates the 12-character entity identification part with
`random_int()` and calculates the two check digits. Every generated LEI is
valid according to the same checksum used by `validate()`.

## Testing and quality checks

```bash
composer test          # Pest
composer analyse       # PHPStan / Larastan
composer format        # Laravel Pint
composer format:test   # Check formatting without changing files
composer check         # Formatting check, static analysis, and tests
```

## Contributing

Issues and pull requests are welcome. Before opening a pull request, run:

```bash
composer check
```

See [CONTRIBUTING](CONTRIBUTING.md) for local setup and contribution
guidelines.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for recent changes.

## Security

If you discover a security issue, please follow the instructions in
[SECURITY](SECURITY.md).

## Credits

- [João Alves](https://github.com/K2ouMais)

## License

The MIT License (MIT). Please see the [License File](LICENSE.md) for more information.
