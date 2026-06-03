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
        $integer = $this->normalizeNumber($number);

        return $this->converters[$lang]->convert($integer);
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
    private function normalizeNumber($number): int
    {
        if (is_string($number)) {
            $number = trim(str_replace([' ', ','], ['', '.'], $number));

            if ($number === '' || ! is_numeric($number)) {
                throw new \InvalidArgumentException('Number must be numeric.');
            }

            $number = str_contains($number, '.') ? (float) $number : (int) $number;
        }

        if (is_float($number) && floor($number) !== $number) {
            throw new \InvalidArgumentException('Only whole numbers are supported.');
        }

        return (int) $number;
    }
}
