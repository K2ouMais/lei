<?php

declare(strict_types=1);

namespace K2ouMais\Lei\Tests;

use K2ouMais\Lei\LeiServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LeiServiceProvider::class,
        ];
    }
}
