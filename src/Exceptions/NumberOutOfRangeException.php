<?php

namespace DavidKhachikyan\NumberToLetter\Exceptions;

use InvalidArgumentException;

class NumberOutOfRangeException extends InvalidArgumentException
{
    /**
     * @param  int|float  $number
     */
    public function __construct($number, int $max, string $language)
    {
        parent::__construct(sprintf(
            'Number %s exceeds the maximum supported value (%d) for language "%s".',
            (string) $number,
            $max,
            $language
        ));
    }
}
