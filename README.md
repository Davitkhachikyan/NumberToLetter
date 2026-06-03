# Number To Letter

Laravel package that converts numbers to words in **English**, **Russian**, and **Armenian**.

## Installation

Stable release (after Packagist has synced your git tag):

```bash
composer require davidkhachikyan/number-to-letter:^1.0
```

If Composer reports *"Could not find a version matching minimum-stability (stable)"*, Packagist only sees `dev-main` so far. Either:

1. Open [the package on Packagist](https://packagist.org/packages/davidkhachikyan/number-to-letter) and click **Update**, then run the command above again (requires a `v1.0.0` tag on GitHub), or
2. Install the development version until the tag is indexed:

```bash
composer require davidkhachikyan/number-to-letter:dev-main
```

To publish a stable version, tag the release and push it:

```bash
git tag v1.0.0
git push origin v1.0.0
```

Then trigger **Update** on Packagist (or set up the [Packagist GitHub webhook](https://packagist.org/about#how-to-update-packages)).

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
NumberToLetter::spell(1234.35, 'en'); // "one thousand two hundred thirty-four point thirty-five"
NumberToLetter::spell('1234,35', 'ru'); // European decimal comma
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

Negative numbers are supported (`minus` / `минус` / `մինուս`).

Decimal numbers are supported (e.g. `1234.35` or `"1234,35"`). The fractional part uses locale-specific separators: `point` (English), `целых` (Russian), `ամբողջ` (Armenian).

## Limits

Integers up to 999 trillion (15 digits). Up to 9 fractional digits.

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
