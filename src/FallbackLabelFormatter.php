<?php

declare(strict_types=1);

namespace AlFalaq\Locale;

use AlFalaq\AlFalaq\SharedKernel\Contracts\FormatsLabels;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\Internal\Numbering;
use AlFalaq\Locale\Internal\SeedLabels;
use AlFalaq\Locale\ValueObjects\NumberingSystem;

/**
 * Deterministic label formatter; no intl, CLDR or ICU data is used.
 *
 * This is the package's default seed pack: project-authored en/ar/fa labels.
 * The fallback order is a formatter policy (ar-EG → ar → en, fa-IR → fa → en,
 * ms-MY → en), never LocaleId::parent(). Unknown keys and domains are returned
 * unchanged; formatted strings are presentation only and never feed calculation.
 */
final readonly class FallbackLabelFormatter implements FormatsLabels
{
    private NumberingSystem $numbering;

    /**
     * Bind a presentation locale and an optional digit-system override.
     *
     * @param LocaleId $locale Validated caller locale.
     * @param NumberingSystem|null $numbering Explicit digit system, or null for the locale default.
     */
    public function __construct(
        private LocaleId $locale,
        ?NumberingSystem $numbering = null,
    ) {
        $this->numbering = Numbering::resolve($locale, $numbering);
    }

    /**
     * Locale this formatter renders.
     *
     * @return LocaleId Validated presentation locale.
     */
    public function locale(): LocaleId
    {
        return $this->locale;
    }

    /**
     * Text direction for the rendered locale.
     *
     * @return string Either 'ltr' or 'rtl'.
     */
    public function direction(): string
    {
        $script = $this->locale->script();
        if ($script === 'Arab' || $script === 'Hebr') {
            return 'rtl';
        }

        return match ($this->locale->language()) {
            'ar', 'fa', 'ur', 'he' => 'rtl',
            default => 'ltr',
        };
    }

    /**
     * Render a number in the configured numbering system.
     *
     * @param int|float $value Finite numeric value.
     * @return string Localised digit string.
     */
    public function number(int|float $value): string
    {
        return Numbering::render($this->numbering, (string) $value);
    }

    /**
     * Translate one frozen domain/key pair, or return the key unchanged.
     *
     * @param string $domain One of the six frozen label domains; unknown domains return the key.
     * @param string $key Key inside that domain; unknown keys are returned unchanged.
     * @return string Presentation label; machine identifiers are never rewritten.
     */
    public function label(string $domain, string $key): string
    {
        foreach (self::fallbackLanguages($this->locale) as $language) {
            $labels = SeedLabels::forLanguage($language);
            if (isset($labels[$domain][$key])) {
                return $labels[$domain][$key];
            }
        }

        return $key;
    }

    /**
     * The formatter's documented fallback chain, ending at English.
     *
     * @param LocaleId $locale Presentation locale.
     * @return list<string> Languages to probe in order.
     */
    private static function fallbackLanguages(LocaleId $locale): array
    {
        $language = $locale->language();

        return $language === 'en' ? ['en'] : [$language, 'en'];
    }
}
