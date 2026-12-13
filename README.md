# al-falaq/locale

Optional localization package for [al-falaq/al-falaq](https://github.com/Al-Falaq/al-falaq).

The core library computes in UTC and owns the presentation contracts (`LocaleId`
and `FormatsLabels`) but ships no translated strings and no `intl` requirement.
This package supplies the formatters and the project-authored seed labels for
`en`, `ar` and `fa`. Formatting is presentation only: it never changes a numeric
answer, an ISO date, an enum key, a unit or a machine status.

## Installation

```sh
composer require al-falaq/locale
```

Requires PHP 8.2+ and `al-falaq/al-falaq` on the `0.6.0` line. Until that tag is
published, the constraint also accepts core `dev-main`, where the contracts
landed. The package declares its own SemVer and the core range it supports.

`ext-intl` is optional: `FallbackLabelFormatter` works without it.

## Usage

```php
use AlFalaq\AlFalaq\SharedKernel\ValueObjects\LocaleId;
use AlFalaq\Locale\FallbackLabelFormatter;
use AlFalaq\Locale\ValueObjects\NumberingSystem;

$formatter = new FallbackLabelFormatter(LocaleId::fromString('ar-EG'));

$formatter->direction();          // 'rtl'
$formatter->number(12);           // '١٢'  (Arabic-Indic digits)
$formatter->label('prayer', 'fajr'); // 'الفجر'
$formatter->label('prayer', 'unknown'); // 'unknown' — never a fabricated label

$latin = new FallbackLabelFormatter(
    LocaleId::fromString('ar-EG'),
    NumberingSystem::LATN,
);
$latin->number(12); // '12' — numbering system is explicitly overridable
```

`IntlLabelFormatter` implements the same port when `ext-intl` is installed. It
delegates labels and direction to the deterministic formatter and uses ICU only
for numbers, pinning the digit system with a `-u-nu-` extension so output does
not depend on host ICU defaults. Without `intl` its constructor throws a
`RuntimeException`; use `FallbackLabelFormatter` instead.

## Fallback and label domains

Fallback is a formatter policy, not `LocaleId::parent()`:

- `ar-EG → ar → en`
- `fa-IR → fa → en`
- `ms-MY → en`

Default digits are `latn` for `en`, `arab` for `ar`, `arabext` for `fa`; a
caller may override them in the constructor. Unknown domains and unknown keys
return the key unchanged, never an exception and never a fabricated translation.

The frozen domains are `prayer` (ten markers), `hijri_month` (1–12),
`criterion` (four criteria), `warning` (eight codes), `status` (five values) and
`method` (19 values).

## Seed labels and community packs

The `en`/`ar`/`fa` seed labels are project-authored and MIT-licensed, like the
package itself. No CLDR or ICU data and no third-party translation catalogue is
copied. The seed pack is deliberately partial: Urdu, Malay, Indonesian, Turkish,
Bengali and other scripts are community-pack-only. Adding a pack widens coverage
without a core release; each pack must declare its source, an MIT-compatible
license and a named maintenance owner. A missing locale falls back to the
documented chain rather than inventing a label.

## Ownership

`al-falaq/locale` and its project-authored seed labels are maintained by the
**Al-Falaq maintainers**, who are also the seed data/source owner (MIT, same
license as the package). Additional community packs must name their own
reviewer/maintainer, source, MIT-compatible license and effective date before
acceptance; that review belongs to the pack, not to the core library.

## Development

```sh
composer install
composer ci
```

`composer ci` runs lint, PER style check, PHPStan max + strict rules, the
PHPUnit snapshot/fallback suite and a `php -n` smoke test proving that the
deterministic formatter works without `intl`. `composer.lock` is not committed
(this is a library).
