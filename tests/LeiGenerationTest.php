<?php

declare(strict_types=1);

use K2ouMais\Lei\Facades\Lei as LeiFacade;
use K2ouMais\Lei\Lei;

beforeEach(function () {
    $this->lei = app(Lei::class);
});

it('generates a valid lei', function () {
    $lei = $this->lei->generate();

    expect($lei)
        ->toBeString()
        ->toHaveLength(20)
        ->toMatch('/^[A-Z0-9]{20}\z/')
        ->and($this->lei->validate($lei))->toBeTrue();
});

it('uses the default lou code and reserved value', function () {
    expect($this->lei->generate())->toStartWith('123400');
});

it('uses the configured lou code and reserved value', function () {
    config()->set('lei.lou_code', 'abcd');
    config()->set('lei.reserved', '12');

    $lei = $this->lei->generate();

    expect($lei)
        ->toStartWith('ABCD12')
        ->and($this->lei->validate($lei))->toBeTrue();
});

it('throws when the lou code is invalid', function (mixed $louCode) {
    config()->set('lei.lou_code', $louCode);

    $this->lei->generate();
})->throws(
    InvalidArgumentException::class,
    'The LEI LOU code must be exactly 4 alphanumeric characters.'
)->with([
    'too short' => 'ABC',
    'too long' => 'TOO-LONG',
    'invalid characters' => 'AB-D',
    'integer' => 1234,
    'null' => null,
]);

it('throws when the reserved value is invalid', function (mixed $reserved) {
    config()->set('lei.reserved', $reserved);

    $this->lei->generate();
})->throws(
    InvalidArgumentException::class,
    'The LEI reserved value must be exactly 2 alphanumeric characters.'
)->with([
    'too short' => '1',
    'too long' => '123',
    'invalid characters' => 'A!',
    'integer' => 12,
    'null' => null,
]);

it('can be resolved from the container', function () {
    expect(app(Lei::class))->toBeInstanceOf(Lei::class);
});

it('works through its facade', function () {
    $lei = LeiFacade::generate();

    expect($lei)
        ->toHaveLength(20)
        ->and(LeiFacade::validate($lei))->toBeTrue();
});
