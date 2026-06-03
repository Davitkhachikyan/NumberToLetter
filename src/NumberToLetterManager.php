<?php

namespace DavidKhachikyan\NumberToLetter;

use DavidKhachikyan\NumberToLetter\Contracts\ConverterInterface;
use DavidKhachikyan\NumberToLetter\Converters\ArmenianConverter;
use DavidKhachikyan\NumberToLetter\Converters\EnglishConverter;
use DavidKhachikyan\NumberToLetter\Converters\RussianConverter;
use DavidKhachikyan\NumberToLetter\Exceptions\UnsupportedLanguageException;

class NumberToLetterManager
{
    /** @var array<string, string> */
    private const LANGUAGE_ALIASES = [
        'en' => 'en',
        'english' => 'en',
        'eng' => 'en',
        'ru' => 'ru',
        'russian' => 'ru',
        'rus' => 'ru',
        'hy' => 'hy',
        'armenian' => 'hy',
        'arm' => 'hy',
        'am' => 'hy',
    ];

    /** @var array<string, ConverterInterface> */
    private array $converters = [];

    private string $defaultLanguage;

    public function __construct(?array $converters = null, ?string $defaultLanguage = null)
    {
        $this->converters = $converters ?? [
            'en' => new EnglishConverter(),
            'ru' => new RussianConverter(),
            'hy' => new ArmenianConverter(),
        ];

        $this->defaultLanguage = $defaultLanguage ?? $this->resolveDefaultLanguage();
    }

    /**
     * @param  int|float|string  $number
     */
    public function spell($number, ?string $lang = null): string
    {
        $lang = $this->resolveLanguage($lang);
        $parsed = $this->parseNumber($number);
        $converter = $this->converters[$lang];

        if ($parsed->hasFraction()) {
            $integer = $parsed->negative ? -$parsed->integer : $parsed->integer;

            return $converter->convertWithFraction($integer, $parsed->fractional);
        }

        $integer = $parsed->negative ? -$parsed->integer : $parsed->integer;

        return $converter->convert($integer);
    }

    /**
     * @return list<string>
     */
    public function supportedLanguages(): array
    {
        return array_keys($this->converters);
    }

    public function resolveLanguage(?string $lang): string
    {
        $lang = strtolower(trim((string) ($lang ?? $this->defaultLanguage)));

        if ($lang === '') {
            $lang = 'en';
        }

        if (! isset(self::LANGUAGE_ALIASES[$lang])) {
            throw new UnsupportedLanguageException($lang, $this->supportedLanguageNames());
        }

        return self::LANGUAGE_ALIASES[$lang];
    }

    /**
     * @return list<string>
     */
    public function supportedLanguageNames(): array
    {
        return array_keys(self::LANGUAGE_ALIASES);
    }

    private function resolveDefaultLanguage(): string
    {
        if (function_exists('config')) {
            $configured = config('number-to-letter.default_language');

            if (is_string($configured) && $configured !== '') {
                return $configured;
            }
        }

        $env = getenv('NUMBER_TO_LETTER_LANG');

        if (is_string($env) && $env !== '') {
            return $env;
        }

        return 'en';
    }

    /**
     * @param  int|float|string  $number
     */
    private function parseNumber($number): ParsedNumber
    {
        $negative = false;

        if (is_string($number)) {
            return $this->parseNumberString($number);
        }

        if (is_float($number)) {
            $negative = $number < 0;
            $number = $this->floatToString(abs($number));

            return $this->parseNumberString(($negative ? '-' : '').$number);
        }

        $negative = $number < 0;

        return new ParsedNumber(abs((int) $number), null, $negative);
    }

    private function parseNumberString(string $number): ParsedNumber
    {
        $number = trim(str_replace(' ', '', $number));

        if ($number === '' || ! preg_match('/^-?[\d.,]+$/', $number)) {
            throw new \InvalidArgumentException('Number must be numeric.');
        }

        $negative = str_starts_with($number, '-');

        if ($negative) {
            $number = substr($number, 1);
        }

        $number = $this->normalizeDecimalSeparators($number);

        if (! str_contains($number, '.')) {
            return new ParsedNumber((int) $number, null, $negative);
        }

        [$integerPart, $fractionalPart] = explode('.', $number, 2);

        if ($integerPart === '') {
            $integerPart = '0';
        }

        return new ParsedNumber(
            (int) $integerPart,
            $fractionalPart === '' ? null : $fractionalPart,
            $negative
        );
    }

    private function normalizeDecimalSeparators(string $number): string
    {
        $dotCount = substr_count($number, '.');
        $commaCount = substr_count($number, ',');

        if ($dotCount > 0 && $commaCount > 0) {
            $number = str_replace(',', '', $number);

            return $number;
        }

        if ($commaCount === 1 && $dotCount === 0) {
            return str_replace(',', '.', $number);
        }

        if ($commaCount > 0 && $dotCount === 0) {
            return str_replace(',', '', $number);
        }

        return $number;
    }

    private function floatToString(float $number): string
    {
        return rtrim(rtrim(sprintf('%.10F', $number), '0'), '.');
    }
}
