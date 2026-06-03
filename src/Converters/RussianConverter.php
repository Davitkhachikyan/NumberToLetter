<?php

namespace DavidKhachikyan\NumberToLetter\Converters;

class RussianConverter extends AbstractConverter
{
    private const ONES_MASCULINE = [
        1 => 'один', 2 => 'два', 3 => 'три', 4 => 'четыре', 5 => 'пять',
        6 => 'шесть', 7 => 'семь', 8 => 'восемь', 9 => 'девять', 10 => 'десять',
        11 => 'одиннадцать', 12 => 'двенадцать', 13 => 'тринадцать', 14 => 'четырнадцать',
        15 => 'пятнадцать', 16 => 'шестнадцать', 17 => 'семнадцать', 18 => 'восемнадцать', 19 => 'девятнадцать',
    ];

    private const ONES_FEMININE = [
        1 => 'одна', 2 => 'две', 3 => 'три', 4 => 'четыре', 5 => 'пять',
        6 => 'шесть', 7 => 'семь', 8 => 'восемь', 9 => 'девять',
    ];

    private const TENS = [
        2 => 'двадцать', 3 => 'тридцать', 4 => 'сорок', 5 => 'пятьдесят',
        6 => 'шестьдесят', 7 => 'семьдесят', 8 => 'восемьдесят', 9 => 'девяносто',
    ];

    private const HUNDREDS = [
        1 => 'сто', 2 => 'двести', 3 => 'триста', 4 => 'четыреста', 5 => 'пятьсот',
        6 => 'шестьсот', 7 => 'семьсот', 8 => 'восемьсот', 9 => 'девятьсот',
    ];

    /** @var array<int, array{0: string, 1: string, 2: string}> */
    private const SCALES = [
        1 => ['тысяча', 'тысячи', 'тысяч'],
        2 => ['миллион', 'миллиона', 'миллионов'],
        3 => ['миллиард', 'миллиарда', 'миллиардов'],
        4 => ['триллион', 'триллиона', 'триллионов'],
    ];

    public function language(): string
    {
        return 'ru';
    }

    protected function zero(): string
    {
        return 'ноль';
    }

    protected function negativePrefix(): string
    {
        return 'минус ';
    }

    protected function decimalSeparator(): string
    {
        return 'целых';
    }

    protected function convertPositive(int $number): string
    {
        $chunks = $this->chunkByThousands($number);
        $parts = [];

        foreach ($chunks as $index => $chunk) {
            if ($chunk === 0) {
                continue;
            }

            $feminineOnes = $index === 1;
            $chunkWords = $this->convertChunk($chunk, $feminineOnes);

            if ($index > 0 && isset(self::SCALES[$index])) {
                $scale = self::SCALES[$index];
                $chunkWords .= ' '.$this->pluralize($chunk, $scale[0], $scale[1], $scale[2]);
            }

            $parts[] = $chunkWords;
        }

        return implode(' ', array_reverse($parts));
    }

    private function convertChunk(int $number, bool $feminineOnes): string
    {
        $parts = [];

        if ($number >= 100) {
            $parts[] = self::HUNDREDS[intdiv($number, 100)];
            $number %= 100;
        }

        if ($number >= 20) {
            $parts[] = self::TENS[intdiv($number, 10)];
            $number %= 10;
        }

        if ($number > 0) {
            if ($feminineOnes && $number < 10) {
                $parts[] = self::ONES_FEMININE[$number];
            } elseif ($number < 20) {
                $parts[] = self::ONES_MASCULINE[$number];
            } else {
                $ones = $feminineOnes ? self::ONES_FEMININE : self::ONES_MASCULINE;
                $parts[] = $ones[$number];
            }
        }

        return implode(' ', $parts);
    }

    /**
     * @return string one of three word forms
     */
    private function pluralize(int $number, string $one, string $few, string $many): string
    {
        $mod10 = $number % 10;
        $mod100 = $number % 100;

        if ($mod10 === 1 && $mod100 !== 11) {
            return $one;
        }

        if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
            return $few;
        }

        return $many;
    }
}
