<?php

declare(strict_types=1);

use K2ouMais\Lei\Lei;

beforeEach(function () {
    $this->lei = app(Lei::class);
});

it('validates a valid lei', function (string $lei) {
    expect($this->lei->validate($lei))->toBeTrue();
})->with([
    '529900T8BM49AURSDO55',
    '5493001KJTIIGC8Y1R12',
    '213800MBWEIJDM5CU638',
    '549300E9PC51EN656011',
    '7LTWFZYICNSX8D621K86',
]);

it('accepts lowercase leis', function () {
    expect($this->lei->validate('529900t8bm49aursdo55'))->toBeTrue();
});

it('rejects a lei with an invalid checksum', function (string $lei) {
    expect($this->lei->validate($lei))->toBeFalse();
})->with([
    '529900T8BM49AURSDO56',
    '12340013KCVCMU58YY44',
]);

it('rejects a lei with an invalid length', function (string $lei) {
    expect($this->lei->validate($lei))->toBeFalse();
})->with([
    'too short' => '529900T8BM49AURSDO5',
    'too long' => '529900T8BM49AURSDO551',
    'empty' => '',
]);

it('rejects a lei with invalid characters', function (string $lei) {
    expect($this->lei->validate($lei))->toBeFalse();
})->with([
    'dash' => '529900T8BM49AURSDO5-',
    'space' => '529900T8BM49AURSDO 5',
    'exclamation mark' => '529900T8BM49AURSDO5!',
]);
