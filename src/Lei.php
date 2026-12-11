<?php

declare(strict_types=1);

namespace K2ouMais\Lei;

use InvalidArgumentException;

final class Lei
{
    private const LEI_LENGTH = 20;

    private const CHECKSUM_BASE = 98;

    private const CHECKSUM_MODULUS = 97;

    private const INITIAL_CHECKSUM = '00';

    private const ENTITY_IDENTIFICATION_LENGTH = 12;

    private const ALPHANUMERIC = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    /**
     * Generate a valid LEI.
     *
     * @throws InvalidArgumentException
     */
    public function generate(): string
    {
        $louCode = config('lei.lou_code', '1234');
        $reserved = config('lei.reserved', '00');

        if (! is_string($louCode) || preg_match('/^[A-Z0-9]{4}\z/i', $louCode) !== 1) {
            throw new InvalidArgumentException(
                'The LEI LOU code must be exactly 4 alphanumeric characters.'
            );
        }

        if (! is_string($reserved) || preg_match('/^[A-Z0-9]{2}\z/i', $reserved) !== 1) {
            throw new InvalidArgumentException(
                'The LEI reserved value must be exactly 2 alphanumeric characters.'
            );
        }

        $base = strtoupper($louCode).strtoupper($reserved).$this->entityIdentification();
        $checksum = self::CHECKSUM_BASE - $this->mod97($base.self::INITIAL_CHECKSUM);

        return $base.str_pad((string) $checksum, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Validate an LEI.
     */
    public function validate(string $lei): bool
    {
        if (strlen($lei) !== self::LEI_LENGTH) {
            return false;
        }

        if (preg_match('/^[A-Z0-9]{20}\z/i', $lei) !== 1) {
            return false;
        }

        return $this->mod97($lei) === 1;
    }

    private function entityIdentification(): string
    {
        $maxIndex = strlen(self::ALPHANUMERIC) - 1;
        $entityIdentification = '';

        for ($i = 0; $i < self::ENTITY_IDENTIFICATION_LENGTH; $i++) {
            $entityIdentification .= self::ALPHANUMERIC[random_int(0, $maxIndex)];
        }

        return $entityIdentification;
    }

    private function mod97(string $value): int
    {
        $remainder = 0;

        foreach (str_split(strtoupper($value)) as $character) {
            $digits = ctype_alpha($character)
                ? (string) (ord($character) - 55)
                : $character;

            foreach (str_split($digits) as $digit) {
                $remainder = ($remainder * 10 + (int) $digit) % self::CHECKSUM_MODULUS;
            }
        }

        return $remainder;
    }
}
