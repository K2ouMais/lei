# Upgrading to 2.0

## Requirements

Version 2.0 requires:

- PHP 8.3 or higher
- Laravel 12 or Laravel 13

Projects on older PHP or Laravel versions can continue using the `1.0.x` line.

## Public API

The public API is unchanged:

```php
$lei = new K2ouMais\Lei\Lei();

$generatedLei = $lei->generate();
$isValid = $lei->validate($generatedLei);
```

The facade and the configuration keys `lei.lou_code` and `lei.reserved` are also
unchanged. No application code changes should be required after upgrading, as
long as the PHP and Laravel requirements are met.

## Removed dependency

The package no longer requires `ext-bcmath`. The mod 97-10 checksum is now
calculated in pure PHP.

## Behaviour changes

- `validate()` returns `false` for input containing characters other than ASCII
  letters and digits. Previously it could throw a `ValueError`.
- Invalid `lou_code` or `reserved` configuration values now throw an
  `InvalidArgumentException` with a clear message instead of generating a
  malformed LEI.
- `spatie/laravel-package-tools` is no longer a runtime dependency. The
  `lei-config` publish tag is unchanged.
