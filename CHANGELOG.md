# Changelog

## 2.1.0 - 2026-12-30

### Added

- Laravel validation rule `K2ouMais\Lei\Rules\LeiRule` and a `lei` validator
  rule alias.
- Coverage job in CI that uploads the HTML and Clover reports as artifacts.
- `CONTRIBUTING.md` with development setup and quality check instructions.

### Changed

- CI tests PHP 8.6 without ignoring platform requirements.
- The quality workflow runs on PHP 8.6 and includes `composer audit`.
- Expanded configuration tests for invalid types, lengths, and characters.
- Clarified in the README that validation and generation work offline and do
  not verify or register LEIs with GLEIF.

## 2.0.0 - 2026-12-11

### Added

- Support for PHP 8.6 (tested with Laravel 13).
- Support for Laravel 13.
- Pest 5 support on PHP 8.4+ with Laravel 13; Pest 4 remains in use on
  PHP 8.3 and Laravel 12.
- PHPStan/Larastan static analysis and a dedicated quality workflow.
- Dependabot configuration for Composer and GitHub Actions.

### Changed

- Requires PHP 8.3+ and Laravel 12/13.
- Replaced `spatie/laravel-package-tools` with a lightweight service provider.
- Removed the `ext-bcmath` requirement. The checksum is calculated in pure PHP.
- Updated the test suite to use known LEI vectors and cover configuration,
  invalid characters, lowercase input, the facade, and container binding.
- Updated PHPUnit configuration to the PHPUnit 12.5 schema.
- Modernized CI: PHP 8.3–8.6, Laravel 12/13, `prefer-lowest`, Pint, and
  PHPStan. The automatic code-style commit workflow was replaced by a
  read-only quality check.

### Fixed

- `validate()` no longer throws a `ValueError` for LEIs containing characters
  other than letters and digits.
- `generate()` no longer relies on a recursive fallback that could return the
  result of an invalid attempt.
- The package now declares `illuminate/support` instead of
  `illuminate/contracts`, matching the APIs it actually uses.
- Removed unused database and factory setup from the test case.

## 1.0.2

- Update to PEST v2

## 1.0.1

- LEIs with more or less than 20 chars should be invalid.
- Add tests for LEI length.
