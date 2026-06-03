<?php

namespace DavidKhachikyan\NumberToLetter\Converters;

class ArmenianConverter extends AbstractConverter
{
    private const DIGITS = [
        0 => 'զրո', 1 => 'մեկ', 2 => 'երկու', 3 => 'երեք', 4 => 'չորս',
        5 => 'հինգ', 6 => 'վեց', 7 => 'յոթ', 8 => 'ութ', 9 => 'ինը',
    ];

    private const TEENS = [
        10 => 'տաս', 11 => 'տասնմեկ', 12 => 'տասներկու', 13 => 'տասներեք',
        14 => 'տասնչորս', 15 => 'տասնհինգ', 16 => 'տասնվեց', 17 => 'տասնյոթ',
        18 => 'տասնութ', 19 => 'տասնինը',
    ];

    private const TENS = [
        2 => 'քսան', 3 => 'երեսուն', 4 => 'քառասուն', 5 => 'հիսուն',
        6 => 'վաթսուն', 7 => 'հինսուն', 8 => 'ութսուն', 9 => 'ինսուն',
    ];

    private const HUNDRED = 'հարյուր';

    /** @var array<int, string> */
    private const SCALES = [
        1 => 'հազար',
        2 => 'միլիոն',
        3 => 'միլիարդ',
        4 => 'տրիլիոն',
    ];

    public function language(): string
    {
        return 'hy';
    }

    protected function zero(): string
    {
        return self::DIGITS[0];
    }

    protected function negativePrefix(): string
    {
        return 'մինուս ';
    }

    protected function decimalSeparator(): string
    {
        return 'ամբողջ';
    }

    protected function convertPositive(int $number): string
    {
        $chunks = $this->chunkByThousands($number);
        $parts = [];

        foreach ($chunks as $index => $chunk) {
            if ($chunk === 0) {
                continue;
            }

            if ($index > 0 && isset(self::SCALES[$index]) && $chunk === 1) {
                $parts[] = self::SCALES[$index];

                continue;
            }

            $chunkWords = $this->convertChunk($chunk);

            if ($index > 0 && isset(self::SCALES[$index])) {
                $chunkWords .= ' '.self::SCALES[$index];
            }

            $parts[] = $chunkWords;
        }

        return implode(' ', array_reverse($parts));
    }

    private function convertChunk(int $number): string
    {
        $parts = [];

        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $remainder = $number % 100;

            if ($hundreds === 1) {
                $parts[] = self::HUNDRED;
            } else {
                $parts[] = self::DIGITS[$hundreds].' '.self::HUNDRED;
            }

            $number = $remainder;
        }

        if ($number >= 10 && $number < 20) {
            $parts[] = self::TEENS[$number];

            return implode(' ', $parts);
        }

        if ($number >= 20) {
            $tens = intdiv($number, 10);
            $ones = $number % 10;

            if ($ones === 0) {
                $parts[] = self::TENS[$tens];
            } else {
                $parts[] = self::TENS[$tens].self::DIGITS[$ones];
            }

            return implode(' ', $parts);
        }

        if ($number > 0) {
            $parts[] = self::DIGITS[$number];
        }

        return implode(' ', $parts);
    }
}
