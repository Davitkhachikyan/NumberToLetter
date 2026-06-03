<?php

namespace DavidKhachikyan\NumberToLetter\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string spell(int|float|string $number, ?string $lang = null)
 * @method static list<string> supportedLanguages()
 *
 * @see \DavidKhachikyan\NumberToLetter\NumberToLetterManager
 */
class NumberToLetter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'number-to-letter';
    }
}
