<?php

declare(strict_types=1);

namespace AlFalaq\Locale;

use AlFalaq\AlFalaq\SharedKernel\Contracts\FormatsLabels;
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\Internal\Numbering;
use AlFalaq\Locale\ValueObjects\NumberingSystem;

/**
 * Opt-in intl adapter for the core presentation port.
 *
 * Labels and direction come from the deterministic formatter; only number()
 * uses ICU. The numbering system is always pinned with a -u-nu- extension so
 * digits do not depend on the host's ICU data defaults. Missing intl throws a
 * clear RuntimeException at construction; FallbackLabelFormatter is the
 * extension-free implementation.
 */
final readonly class IntlLabelFormatter implements FormatsLabels
{
    private FallbackLabelFormatter $fallback;

    private \NumberFormatter $formatter;

    /**
     * Bind a presentation locale and an optional digit-system override.
     *
     * @param LocaleId $locale Validated caller locale.
     * @param NumberingSystem|null $numbering Explicit digit system, or null for the locale default.
     */
    public function __construct(LocaleId $locale, ?NumberingSystem $numbering = null)
    {
        if (! extension_loaded('intl')) {
            throw new \RuntimeException(
                'IntlLabelFormatter requires ext-intl; use FallbackLabelFormatter without it.',
            );
        }

        $this->fallback = new FallbackLabelFormatter($locale, $numbering);

        $system = Numbering::resolve($locale, $numbering);
        $icuLocale = str_replace('-', '_', (string) $locale) . '-u-nu-' . $system->value;
        $this->formatter = new \NumberFormatter($icuLocale, \NumberFormatter::DECIMAL);
    }

    /**
     * Locale this formatter renders.
     *
     * @return LocaleId Validated presentation locale.
     */
    public function locale(): LocaleId
    {
        return $this->fallback->locale();
    }

    /**
     * Text direction for the rendered locale.
     *
     * @return string Either 'ltr' or 'rtl'.
     */
    public function direction(): string
    {
        return $this->fallback->direction();
    }

    /**
     * Render a number through ICU with the explicit numbering system.
     *
     * @param int|float $value Finite numeric value.
     * @return string Localised digit string.
     */
    public function number(int|float $value): string
    {
        $formatted = $this->formatter->format($value);
        if ($formatted === false) {
            throw new \RuntimeException('intl could not format the supplied number.');
        }

        return $formatted;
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
        return $this->fallback->label($domain, $key);
    }
}
