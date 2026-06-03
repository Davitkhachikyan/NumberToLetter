<?php

namespace DavidKhachikyan\NumberToLetter\Converters;

use DavidKhachikyan\NumberToLetter\Contracts\ConverterInterface;
use DavidKhachikyan\NumberToLetter\Exceptions\NumberOutOfRangeException;

abstract class AbstractConverter implements ConverterInterface
{
    protected const MAX_VALUE = 999_999_999_999_999;

    protected const MAX_FRACTIONAL_DIGITS = 9;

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

    public function convertWithFraction(int $integer, ?string $fractional): string
    {
        $negative = $integer < 0;
        $integer = abs($integer);
        $fractional = $this->normalizeFractionalDigits($fractional);

        if ($fractional === null) {
            return $this->convert($negative ? -$integer : $integer);
        }

        if ($integer > static::MAX_VALUE) {
            throw new NumberOutOfRangeException($integer, static::MAX_VALUE, $this->language());
        }

        $integerWords = $integer === 0
            ? $this->zero()
            : $this->convertPositive($integer);

        $fractionalValue = (int) ltrim($fractional, '0');
        $fractionalWords = $fractionalValue === 0
            ? $this->zero()
            : $this->convertPositive($fractionalValue);

        $result = $integerWords.' '.$this->decimalSeparator().' '.$fractionalWords;

        return $negative ? $this->negativePrefix().$result : $result;
    }

    abstract protected function zero(): string;

    abstract protected function decimalSeparator(): string;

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

    protected function normalizeFractionalDigits(?string $fractional): ?string
    {
        if ($fractional === null || $fractional === '') {
            return null;
        }

        if (! preg_match('/^\d+$/', $fractional)) {
            throw new \InvalidArgumentException('Fractional part must contain only digits.');
        }

        if (strlen($fractional) > static::MAX_FRACTIONAL_DIGITS) {
            throw new \InvalidArgumentException(
                'Fractional part exceeds maximum of '.static::MAX_FRACTIONAL_DIGITS.' digits.'
            );
        }

        if (preg_match('/^0+$/', $fractional)) {
            return null;
        }

        return $fractional;
    }
}
