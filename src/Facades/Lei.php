<?php

declare(strict_types=1);

namespace K2ouMais\Lei\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string generate()
 * @method static bool validate(string $lei)
 *
 * @see \K2ouMais\Lei\Lei
 */
final class Lei extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \K2ouMais\Lei\Lei::class;
    }
}
