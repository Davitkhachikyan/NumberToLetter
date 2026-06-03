# Number To Letter

Laravel package that converts numbers to words in **English**, **Russian**, and **Armenian**.

## Installation

```bash
composer require davidkhachikyan/number-to-letter
```

Laravel auto-discovers the service provider. Optional config:

```bash
php artisan vendor:publish --tag=number-to-letter-config
```

Set default language in `.env`:

```env
NUMBER_TO_LETTER_LANG=en
```

## Usage

### Facade

```php
use DavidKhachikyan\NumberToLetter\Facades\NumberToLetter;

NumberToLetter::spell(123, 'en');   // "one hundred twenty-three"
NumberToLetter::spell(123, 'ru');   // "сто двадцать три"
NumberToLetter::spell(123, 'hy');   // "հարյուր քսաներեք"
```

### Dependency injection

```php
use DavidKhachikyan\NumberToLetter\NumberToLetterManager;

public function show(NumberToLetterManager $converter)
{
    return $converter->spell(42, 'armenian'); // քառասուներկու
}
```

### Helper (optional)

You can bind a global helper in your app, or call the manager directly:

```php
app('number-to-letter')->spell(1000, 'ru'); // "одна тысяча"
```

## Languages

| Code | Aliases |
|------|---------|
| `en` | `english`, `eng` |
| `ru` | `russian`, `rus` |
| `hy` | `armenian`, `arm`, `am` |

Negative integers are supported (`minus` / `минус` / `մինուս`).

## Limits

Whole numbers only, up to 999 trillion (15 digits). Decimal values throw an exception.

## Testing

```bash
composer install
composer test
```

Add to `composer.json` scripts:

```json
"scripts": {
    "test": "phpunit"
}
```

## License

MIT
# NumberToLetter
