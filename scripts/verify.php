<?php

require __DIR__.'/../vendor/autoload.php';

use DavidKhachikyan\NumberToLetter\NumberToLetterManager;

$manager = new NumberToLetterManager;

$cases = [
    [123, 'en', 'one hundred twenty-three'],
    [123, 'ru', 'сто двадцать три'],
    [123, 'hy', 'հարյուր քսաներեք'],
    [1000, 'ru', 'одна тысяча'],
    [1000, 'hy', 'հազար'],
    [21, 'hy', 'քսանմեկ'],
    [1234.35, 'en', 'one thousand two hundred thirty-four point thirty-five'],
    ['1234.15', 'ru', 'одна тысяча двести тридцать четыре целых пятнадцать'],
];

$failed = 0;

foreach ($cases as [$number, $lang, $expected]) {
    $actual = $manager->spell($number, $lang);
    $ok = $actual === $expected;

    echo ($ok ? 'OK' : 'FAIL'), " {$number} ({$lang}): {$actual}\n";

    if (! $ok) {
        echo "  expected: {$expected}\n";
        $failed++;
    }
}

exit($failed > 0 ? 1 : 0);
