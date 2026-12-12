<?php

declare(strict_types=1);

namespace AlFalaq\Locale\Tests;

use AlFalaq\AlFalaq\SharedKernel\Contracts\FormatsLabels;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\IntlLabelFormatter;
use AlFalaq\Locale\ValueObjects\NumberingSystem;
use PHPUnit\Framework\TestCase;

final class IntlLabelFormatterTest extends TestCase
{
    protected function setUp(): void
    {
        if (! extension_loaded('intl')) {
            self::markTestSkipped('ext-intl is opt-in; the deterministic formatter is tested separately.');
        }
    }

    public function testItImplementsTheCorePresentationPort(): void
    {
        $formatter = new IntlLabelFormatter(LocaleId::fromString('ar-EG'));

        self::assertInstanceOf(FormatsLabels::class, $formatter);
        self::assertSame('rtl', $formatter->direction());
        self::assertSame('الفجر', $formatter->label('prayer', 'fajr'));
    }

    public function testNumberUsesTheExplicitNumberingSystem(): void
    {
        $arabic = new IntlLabelFormatter(LocaleId::fromString('ar-EG'));
        self::assertSame('١٢', $arabic->number(12));

        $arabicWithLatinDigits = new IntlLabelFormatter(
            LocaleId::fromString('ar-EG'),
            NumberingSystem::LATN,
        );
        self::assertSame('12', $arabicWithLatinDigits->number(12));

        $englishWithExtendedDigits = new IntlLabelFormatter(
            LocaleId::fromString('en-US'),
            NumberingSystem::ARABEXT,
        );
        self::assertSame('۱۲', $englishWithExtendedDigits->number(12));
    }

    public function testUnknownKeysAreReturnedUnchanged(): void
    {
        $formatter = new IntlLabelFormatter(LocaleId::fromString('fa-IR'));

        self::assertSame('untranslated', $formatter->label('prayer', 'untranslated'));
        self::assertSame('untranslated', $formatter->label('unknown_domain', 'untranslated'));
    }
}
