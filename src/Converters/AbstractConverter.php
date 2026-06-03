<?php

namespace DavidKhachikyan\NumberToLetter\Converters;

use DavidKhachikyan\NumberToLetter\Contracts\ConverterInterface;
use DavidKhachikyan\NumberToLetter\Exceptions\NumberOutOfRangeException;

abstract class AbstractConverter implements ConverterInterface
{
    protected const MAX_VALUE = 999_999_999_999_999;

    public function convert(int $number): string
    {
        if ($number < 0) {
            return $this->negativePrefix().$this->convert(abs($number));
        }

        if ($number === 0) {
            return $this->zero();
        }

        if ($number > static::MAX_VALUE) {
            throw new NumberOutOfRangeException($number, static::MAX_VALUE, $this->language());
        }

        return $this->convertPositive($number);
    }

    abstract protected function zero(): string;

    abstract protected function negativePrefix(): string;

    abstract protected function convertPositive(int $number): string;

    /**
     * @return array<int, string>
     */
    protected function chunkByThousands(int $number): array
    {
        $chunks = [];

        while ($number > 0) {
            $chunks[] = $number % 1000;
            $number = intdiv($number, 1000);
        }

        return $chunks;
    }

    protected function joinParts(array $parts): string
    {
        $parts = array_values(array_filter($parts, fn (string $part) => $part !== ''));

        return implode($this->partsSeparator(), $parts);
    }

    protected function partsSeparator(): string
    {
        return ' ';
    }
}
