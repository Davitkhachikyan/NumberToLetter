<?php

namespace DavidKhachikyan\NumberToLetter;

final class ParsedNumber
{
    public function __construct(
        public readonly int $integer,
        public readonly ?string $fractional,
        public readonly bool $negative,
    ) {}

    public function hasFraction(): bool
    {
        return $this->fractional !== null;
    }
}
