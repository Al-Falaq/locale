# Changelog

## 0.1.0

- Initial optional localization package on the `0.6.0` core contract line.
- `FallbackLabelFormatter`: deterministic, `intl`-free implementation of the
  core `FormatsLabels` port with project-authored `en`/`ar`/`fa` seed labels,
  documented fallback order and explicit numbering-system override.
- `IntlLabelFormatter`: opt-in ICU adapter with pinned `-u-nu-` digit systems.
- `NumberingSystem` (`latn`, `arab`, `arabext`) and snapshot/fallback tests,
  including a no-`intl` smoke run.
