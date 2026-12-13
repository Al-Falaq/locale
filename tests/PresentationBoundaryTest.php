<?php

declare(strict_types=1);

namespace AlFalaq\Locale\Tests;

use AlFalaq\AlFalaq\SharedKernel\Enums\WarningCode;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\CalculationWarning;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\FallbackLabelFormatter;
use PHPUnit\Framework\TestCase;

final class PresentationBoundaryTest extends TestCase
{
    public function testZoneOffsetCrossingTheDisplayedDateDoesNotRewriteDates(): void
    {
        $utc = new \DateTimeImmutable('2026-12-13 20:30:00', new \DateTimeZone('UTC'));
        $local = $utc->setTimezone(new \DateTimeZone('Pacific/Kiritimati'));

        // UTC date and displayed date differ by a day across UTC+14.
        self::assertSame('2026-12-13', $utc->format('Y-m-d'));
        self::assertSame('2026-12-14', $local->format('Y-m-d'));

        $formatter = new FallbackLabelFormatter(LocaleId::fromString('ar-EG'));

        self::assertSame('الفجر', $formatter->label('prayer', 'fajr'));
        self::assertSame('2026-12-14', $formatter->label('prayer', $local->format('Y-m-d')));
        self::assertSame('١٤', $formatter->number((int) $local->format('d')));
    }

    public function testWirePayloadKeepsMachineCodesWhileLabelsAreLocalized(): void
    {
        $warning = new CalculationWarning(
            WarningCode::TABULAR_CALENDAR_ESTIMATE,
            'Tabular calendar estimate',
        );
        $payload = json_encode($warning->toArray(), JSON_THROW_ON_ERROR);

        $formatter = new FallbackLabelFormatter(LocaleId::fromString('ar'));
        $label = $formatter->label('warning', $warning->code->value);

        self::assertSame('تقدير تقويم جدولي', $label);
        self::assertStringContainsString('tabular_calendar_estimate', $payload);
        self::assertStringNotContainsString($label, $payload);
    }
}
