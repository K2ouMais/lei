# Contributing

Issues and pull requests are welcome.

## Development setup

Clone the repository and install the development dependencies:

```bash
composer update
```

## Quality checks

Run the full check suite before opening a pull request:

```bash
composer check
```

You can also run the individual checks:

```bash
composer format:test   # Check code style without changing files
composer format        # Fix code style with Laravel Pint
composer analyse       # Run PHPStan / Larastan
composer test          # Run Pest tests
composer test-coverage # Run Pest with code coverage
```

Please add or update tests for behavioural changes and keep the documentation
and changelog in sync with your changes.
