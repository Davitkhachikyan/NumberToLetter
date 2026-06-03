<?php

namespace DavidKhachikyan\NumberToLetter\Exceptions;

use InvalidArgumentException;

class UnsupportedLanguageException extends InvalidArgumentException
{
    public function __construct(string $language, array $supported)
    {
        parent::__construct(sprintf(
            'Language "%s" is not supported. Supported languages: %s.',
            $language,
            implode(', ', $supported)
        ));
    }
}
