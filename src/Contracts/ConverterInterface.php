<?php

namespace DavidKhachikyan\NumberToLetter\Contracts;

interface ConverterInterface
{
    public function convert(int $number): string;

    public function language(): string;
}
