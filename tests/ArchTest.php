<?php

declare(strict_types=1);

arch('source code uses strict types')
    ->expect('K2ouMais\Lei')
    ->toUseStrictTypes();

arch('source code does not use debugging functions')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->each->not->toBeUsed();
