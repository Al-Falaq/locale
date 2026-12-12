<?php

declare(strict_types=1);

// Run as `php -n tests/no-intl.php`: no extensions, therefore no intl.
// The deterministic formatter must still satisfy the frozen port contract.
require dirname(__DIR__) . '/vendor/autoload.php';

use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\FallbackLabelFormatter;
use AlFalaq\Locale\IntlLabelFormatter;

$check = static function (bool $condition, string $message): void {
    if (! $condition) {
        throw new RuntimeException($message);
    }
};

if (extension_loaded('intl')) {
    throw new RuntimeException('This smoke test must run with `php -n` (intl disabled).');
}

$formatter = new FallbackLabelFormatter(LocaleId::fromString('ar-EG'));
$check($formatter->direction() === 'rtl', 'Arabic direction must be rtl without intl.');
$check($formatter->number(12) === '١٢', 'Arabic-Indic digits must work without intl.');
$check($formatter->label('prayer', 'fajr') === 'الفجر', 'Seed labels must work without intl.');

$threw = false;
try {
    new IntlLabelFormatter(LocaleId::fromString('en'));
} catch (RuntimeException) {
    $threw = true;
}
$check($threw, 'IntlLabelFormatter must fail clearly when intl is absent.');

echo "no-intl smoke ok\n";
