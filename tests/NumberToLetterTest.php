<?php

namespace DavidKhachikyan\NumberToLetter\Tests;

use DavidKhachikyan\NumberToLetter\Exceptions\UnsupportedLanguageException;
use DavidKhachikyan\NumberToLetter\NumberToLetterManager;

class NumberToLetterTest extends TestCase
{
    private NumberToLetterManager $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->manager = new NumberToLetterManager;
    }

    public function test_english_basic_numbers(): void
    {
        $this->assertSame('zero', $this->manager->spell(0, 'en'));
        $this->assertSame('one', $this->manager->spell(1, 'en'));
        $this->assertSame('twenty-one', $this->manager->spell(21, 'en'));
        $this->assertSame('one hundred', $this->manager->spell(100, 'en'));
        $this->assertSame('one thousand two hundred thirty-four', $this->manager->spell(1234, 'en'));
        $this->assertSame('minus forty-two', $this->manager->spell(-42, 'en'));
    }

    public function test_russian_basic_numbers(): void
    {
        $this->assertSame('ноль', $this->manager->spell(0, 'ru'));
        $this->assertSame('двадцать один', $this->manager->spell(21, 'ru'));
        $this->assertSame('одна тысяча', $this->manager->spell(1000, 'ru'));
        $this->assertSame('две тысячи', $this->manager->spell(2000, 'ru'));
        $this->assertSame('пять тысяч', $this->manager->spell(5000, 'ru'));
        $this->assertSame('сто двадцать три', $this->manager->spell(123, 'ru'));
        $this->assertSame('минус сорок два', $this->manager->spell(-42, 'ru'));
    }

    public function test_armenian_basic_numbers(): void
    {
        $this->assertSame('զրո', $this->manager->spell(0, 'hy'));
        $this->assertSame('մեկ', $this->manager->spell(1, 'hy'));
        $this->assertSame('քսանմեկ', $this->manager->spell(21, 'hy'));
        $this->assertSame('հարյուր', $this->manager->spell(100, 'hy'));
        $this->assertSame('հարյուր քսաներեք', $this->manager->spell(123, 'hy'));
        $this->assertSame('հազար', $this->manager->spell(1000, 'hy'));
        $this->assertSame('միլիոն', $this->manager->spell(1_000_000, 'hy'));
        $this->assertSame('մինուս քառասուներկու', $this->manager->spell(-42, 'hy'));
    }

    public function test_language_aliases(): void
    {
        $this->assertSame('one', $this->manager->spell(1, 'english'));
        $this->assertSame('один', $this->manager->spell(1, 'russian'));
        $this->assertSame('մեկ', $this->manager->spell(1, 'armenian'));
    }

    public function test_string_numbers_are_accepted(): void
    {
        $this->assertSame('one hundred', $this->manager->spell('100', 'en'));
        $this->assertSame('сто', $this->manager->spell('100', 'ru'));
    }

    public function test_default_language_constructor_option(): void
    {
        $manager = new NumberToLetterManager(defaultLanguage: 'ru');

        $this->assertSame('пять', $manager->spell(5));
    }

    public function test_unsupported_language_throws(): void
    {
        $this->expectException(UnsupportedLanguageException::class);

        $this->manager->spell(1, 'fr');
    }
}
