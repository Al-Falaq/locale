# al-falaq/locale

[![CI](https://github.com/Al-Falaq/locale/actions/workflows/test.yml/badge.svg)](https://github.com/Al-Falaq/locale/actions/workflows/test.yml)
[![Latest Version](https://img.shields.io/packagist/v/al-falaq/locale.svg)](https://packagist.org/packages/al-falaq/locale)
[![Total Downloads](https://img.shields.io/packagist/dt/al-falaq/locale.svg)](https://packagist.org/packages/al-falaq/locale)
[![PHP Version](https://img.shields.io/packagist/php-v/al-falaq/locale.svg)](https://www.php.net/)
[![License](https://img.shields.io/github/license/Al-Falaq/locale.svg)](LICENSE)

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
Bengali and other scripts are community-pack-only. A missing locale falls back to
the documented chain rather than inventing a label.

A **community pack** is accepted and shipped only when it declares all four of:

1. **Source** — where the label strings came from (URL or named catalogue).
2. **MIT-compatible licence** — SPDX id or explicit licence text compatible
   with MIT; an unknown or incompatible licence is rejected.
3. **Reviewer/maintainer** — a named maintainer accountable for the pack.
4. **Effective date** — the date the pack's labels became current.

A pack missing **any** one of these fields stays community-only and is **not
shipped** in this package. Widening coverage does not require a core release, but
it does require this complete declaration; the review belongs to the pack, not to
the core library.

## Ownership and attestation

`al-falaq/locale` and its project-authored seed labels are maintained by the
**Al-Falaq maintainers**, who are also the seed data/source owner (MIT, same
license as the package).

`release-manifest.json` attests to the seed pack (`locale.seed.en-ar-fa.v1`,
revision `1`). Its `values` are the exact lines of the canonical label file
`src/Internal/SeedLabels.php`; `digest` is `sha256(implode("\n", values))` with
no trailing newline. The digest is an **integrity** check (the shipped lines have
not changed), not an authenticity guarantee; authenticity and review ownership
are the maintainer's responsibility. A corrected seed pack is a new revision
with `previous_revision` pointing at its predecessor, so historical results stay
reproducible.

Verify the manifest and its tie to the shipped label source with:

```sh
php tools/verify_manifest.php release-manifest.json
php tools/check_seed_labels.php release-manifest.json
```

Both run offline with plain PHP. CI runs them on every push and pull request.

## Development

```sh
composer install
composer ci
```

`composer ci` runs lint, PER style check, PHPStan max + strict rules, the
PHPUnit snapshot/fallback suite, the `php -n` smoke test proving that the
deterministic formatter works without `intl`, and the manifest/seed-source
verification. `composer.lock` is not committed (this is a library).

Supply-chain ownership stays with this package: CI runs `composer audit` and
generates a CycloneDX 1.5 SBOM (`composer sbom`) from the installed dependency
metadata, with no runtime dependency added. The Al-Falaq maintainers own this
package's audit and SBOM, as they own the seed labels.
