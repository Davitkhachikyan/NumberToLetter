<?php

namespace DavidKhachikyan\NumberToLetter\Converters;

class EnglishConverter extends AbstractConverter
{
    private const ONES = [
        1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
        6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten',
        11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen',
        15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen',
    ];

    private const TENS = [
        2 => 'twenty', 3 => 'thirty', 4 => 'forty', 5 => 'fifty',
        6 => 'sixty', 7 => 'seventy', 8 => 'eighty', 9 => 'ninety',
    ];

    private const SCALES = [
        1 => 'thousand',
        2 => 'million',
        3 => 'billion',
        4 => 'trillion',
    ];

    public function language(): string
    {
        return 'en';
    }

    protected function zero(): string
    {
        return 'zero';
    }

    protected function negativePrefix(): string
    {
        return 'minus ';
    }

    protected function decimalSeparator(): string
    {
        return 'point';
    }

    protected function convertPositive(int $number): string
    {
        $chunks = $this->chunkByThousands($number);
        $parts = [];

        foreach ($chunks as $index => $chunk) {
            if ($chunk === 0) {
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
            $parts[] = self::ONES[intdiv($number, 100)].' hundred';
            $number %= 100;
        }

        if ($number >= 20) {
            $tens = self::TENS[intdiv($number, 10)];
            $ones = $number % 10;

            $parts[] = $ones > 0 ? $tens.'-'.self::ONES[$ones] : $tens;
        } elseif ($number > 0) {
            $parts[] = self::ONES[$number];
        }

        return implode(' ', $parts);
    }
}
