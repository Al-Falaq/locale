<?php

declare(strict_types=1);

namespace AlFalaq\Locale\Tests;

use AlFalaq\AlFalaq\SharedKernel\Contracts\FormatsLabels;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\FallbackLabelFormatter;
use AlFalaq\Locale\ValueObjects\NumberingSystem;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FallbackLabelFormatterTest extends TestCase
{
    public function testItImplementsTheCorePresentationPort(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('en'));

        self::assertInstanceOf(FormatsLabels::class, $formatter);
        self::assertSame('en', (string) $formatter->locale());
    }

    public function testLatinLocaleUsesLtrLatinDigitsAndEnglishLabels(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('en-US'));

        self::assertSame('ltr', $formatter->direction());
        self::assertSame('1234', $formatter->number(1234));
        self::assertSame('Fajr', $formatter->label('prayer', 'fajr'));
        self::assertSame('Muharram', $formatter->label('hijri_month', '1'));
    }

    public function testArabicLocaleUsesRtlArabicIndicDigitsAndArabicLabels(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('ar-EG'));

        self::assertSame('rtl', $formatter->direction());
        self::assertSame('١٢', $formatter->number(12));
        self::assertSame('الفجر', $formatter->label('prayer', 'fajr'));
        self::assertSame('رمضان', $formatter->label('hijri_month', '9'));
    }

    public function testPersianLocaleUsesRtlExtendedArabicDigits(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('fa-IR'));

        self::assertSame('rtl', $formatter->direction());
        self::assertSame('۱۲', $formatter->number(12));
        self::assertSame('اذان صبح', $formatter->label('prayer', 'fajr'));
    }

    public function testMissingLocaleFallsBackWithoutFabricatingATranslation(): void
    {
        $arabic = new FallbackLabelFormatter(LocaleId::fromString('ar-EG'));
        self::assertSame('الفجر', $arabic->label('prayer', 'fajr'));

        $malay = new FallbackLabelFormatter(LocaleId::fromString('ms-MY'));
        self::assertSame('ltr', $malay->direction());
        self::assertSame('7', $malay->number(7));
        self::assertSame('Fajr', $malay->label('prayer', 'fajr'));
        self::assertSame('unknown_key', $malay->label('prayer', 'unknown_key'));
        self::assertSame('fajr', $malay->label('unknown_domain', 'fajr'));
    }

    public function testNumberingSystemIsExplicitlyOverridable(): void
    {
        $latinWithArabicDigits = new FallbackLabelFormatter(
            LocaleId::fromString('en'),
            NumberingSystem::ARAB,
        );
        self::assertSame('٧', $latinWithArabicDigits->number(7));

        $arabicWithLatinDigits = new FallbackLabelFormatter(
            LocaleId::fromString('ar'),
            NumberingSystem::LATN,
        );
        self::assertSame('7', $arabicWithLatinDigits->number(7));
    }

    public function testFractionalAndNegativeValuesUseTheSameDigitMap(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('ar'));

        self::assertSame('-١٢٫٥', $formatter->number(-12.5));
    }

    public function testMixedLocalizedAndMachineValuesStayNeutral(): void
    {
        $formatter = new FallbackLabelFormatter(LocaleId::fromString('ar'));

        self::assertSame('مكتمل', $formatter->label('status', 'complete'));
        // A date-looking or unknown key is presentation input, never rewritten.
        self::assertSame('2026-12-13', $formatter->label('prayer', '2026-12-13'));
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function frozenDomainKeys(): array
    {
        return [
            'prayer' => ['prayer', [
                'imsak', 'fajr', 'sunrise', 'syuruk', 'ishraq', 'dhuha',
                'dhuhr', 'asr', 'maghrib', 'isha',
            ]],
            'hijri_month' => ['hijri_month', [
                '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12',
            ]],
            'criterion' => ['criterion', [
                'yallop', 'odeh', 'mabims1992', 'neomabims2021',
            ]],
            'warning' => ['warning', [
                'delta_t_extrapolated', 'polar_fallback_applied',
                'sunset_frame_maghrib_fallback', 'moonset_indeterminate',
                'crescent_criterion_is_not_observation', 'generated_calendar_table',
                'tabular_calendar_estimate', 'unidentified_calculation_source',
            ]],
            'status' => ['status', [
                'complete', 'extrapolated', 'fallback_applied',
                'indeterminate', 'decision_required',
            ]],
            'method' => ['method', [
                'none', 'muslim_world_league', 'egyptian', 'karachi',
                'umm_al_qura', 'dubai', 'moon_sighting_committee',
                'north_america', 'kuwait', 'qatar', 'singapore', 'turkey',
                'tehran', 'morocco', 'jakim', 'kemenag', 'muis', 'brunei', 'uoif',
            ]],
        ];
    }

    /**
     * @param list<string> $keys
     */
    #[DataProvider('frozenDomainKeys')]
    public function testSeedPackCoversEveryFrozenKey(string $domain, array $keys): void
    {
        foreach (['en', 'ar', 'fa'] as $language) {
            $formatter = new FallbackLabelFormatter(LocaleId::fromString($language));

            foreach ($keys as $key) {
                $label = $formatter->label($domain, $key);
                self::assertNotSame($key, $label, sprintf('%s/%s/%s returned its key', $language, $domain, $key));
                self::assertNotSame('', trim($label), sprintf('%s/%s/%s is blank', $language, $domain, $key));
            }
        }
    }
}
