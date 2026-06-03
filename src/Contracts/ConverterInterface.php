<?php

namespace DavidKhachikyan\NumberToLetter\Contracts;

interface ConverterInterface
{
    public function convert(int $number): string;

    public function convertWithFraction(int $integer, ?string $fractional): string;

    public function language(): string;
}
