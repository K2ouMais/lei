<?php

declare(strict_types=1);

namespace K2ouMais\Lei\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use K2ouMais\Lei\Lei;

final class LeiRule implements ValidationRule
{
    public const MESSAGE = 'The :attribute must be a valid LEI.';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! app(Lei::class)->validate($value)) {
            $fail(self::MESSAGE);
        }
    }
}
