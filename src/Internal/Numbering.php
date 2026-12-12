<?php

declare(strict_types=1);

namespace AlFalaq\Locale\Internal;

use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\ValueObjects\NumberingSystem;

/**
 * @internal Shared digit-system resolution for both formatters.
 */
final class Numbering
{
    /**
     * Resolve the explicit override, or the documented default for a language.
     *
     * @param LocaleId $locale Presentation locale supplied by the caller.
     * @param NumberingSystem|null $override Explicit digit system, or null for the default.
     * @return NumberingSystem Digit system used for rendering.
     */
    public static function resolve(LocaleId $locale, ?NumberingSystem $override): NumberingSystem
    {
        if ($override !== null) {
            return $override;
        }

        return match ($locale->language()) {
            'ar' => NumberingSystem::ARAB,
            'fa' => NumberingSystem::ARABEXT,
            default => NumberingSystem::LATN,
        };
    }

    /**
     * Rewrite the decimal digits of an already-formatted numeric string.
     *
     * @param NumberingSystem $system Digit system to render.
     * @param string $value Formatted value with ASCII digits and a dot separator.
     * @return string Value with the requested digits.
     */
    public static function render(NumberingSystem $system, string $value): string
    {
        return match ($system) {
            NumberingSystem::LATN => $value,
            NumberingSystem::ARAB => str_replace(
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.'],
                ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '٫'],
                $value,
            ),
            NumberingSystem::ARABEXT => str_replace(
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.'],
                ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٫'],
                $value,
            ),
        };
    }
}
