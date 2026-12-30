<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Validator;
use K2ouMais\Lei\Rules\LeiRule;

it('passes for valid leis', function (string $lei) {
    $validator = Validator::make(
        ['lei' => $lei],
        ['lei' => ['required', new LeiRule]]
    );

    expect($validator->passes())->toBeTrue();
})->with([
    '529900T8BM49AURSDO55',
    '529900t8bm49aursdo55',
]);

it('fails for invalid leis', function (string $lei) {
    $validator = Validator::make(
        ['lei' => $lei],
        ['lei' => ['required', new LeiRule]]
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('lei'))->toBe('The lei must be a valid LEI.');
})->with([
    'invalid checksum' => '529900T8BM49AURSDO56',
    'too short' => '529900T8BM49AURSDO5',
    'invalid characters' => '529900T8BM49AURSDO5-',
]);

it('fails for non-string values', function (mixed $value) {
    $failed = false;
    $fail = function (string $message) use (&$failed): void {
        $failed = $message === LeiRule::MESSAGE;
    };

    (new LeiRule)->validate('lei', $value, $fail);

    expect($failed)->toBeTrue();
})->with([
    'null' => null,
    'integer' => 123,
    'array' => [['529900T8BM49AURSDO55']],
]);

it('passes with the lei validation rule alias', function (string $lei) {
    $validator = Validator::make(
        ['lei' => $lei],
        ['lei' => ['required', 'lei']]
    );

    expect($validator->passes())->toBeTrue();
})->with([
    '529900T8BM49AURSDO55',
    '529900t8bm49aursdo55',
]);

it('fails with the lei validation rule alias', function () {
    $validator = Validator::make(
        ['lei' => 'invalid'],
        ['lei' => ['required', 'lei']]
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('lei'))->toBe('The lei must be a valid LEI.');
});
