# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [4.0.0] - 2026-12-23

### Breaking

- **Custom assertion error messages are no longer sprintf formats.**
  A non-empty `$message` passed to `validBase64`, `validURI`, `validURL`, or
  `validURN` is treated as a complete, literal message. The library will not
  interpolate the failing value into it. Empty `$message` still uses the
  built-in default template.
- **`validURI`, `validURL`, and `validURN` return parsed URI objects**, not the
  input string:
  - `validURN(string $value, …): \Uri\Rfc3986\Uri`
  - `validURL(string $value, …): \Uri\WhatWg\Url`
  - `validURI(string $value, …): \Uri\Rfc3986\Uri|\Uri\WhatWg\Url`
- **`Assert::getUri()` has been removed.** Use the return value of the
  assertion instead of a static side channel.
- **Exception parameter is a class-name string**, not a `Throwable` instance.
  Documented signature is now `string $exception = ''` (must name a class that
  is a `Throwable`). Passing `?Throwable $exception = null` was never the
  real API; the docs are corrected to match behaviour.

### Security

- **CWE-134 (Uncontrolled Format String):** custom assertions no longer pass a
  caller-supplied message through `sprintf`. This closes a memory-exhaustion
  path when untrusted data had been interpolated into the message before the
  assertion ran.
- Exception messages re-thrown from the wrapper are truncated to 1024 bytes
  before being wrapped in `AssertionFailedException` (or a caller-supplied
  exception class).
- `__callStatic` now catches `ArgumentCountError` and `ValueError` in addition
  to `InvalidArgumentException`, so malformed format strings from upstream
  assertions surface as the configured assertion exception instead of leaking
  raw engine errors.

### Added

- Support for `webmozart/assert` **~2.6**, including:
  - `isListOf` / `isNonEmptyListOf`
  - `nullOrIsListOf` / `nullOrIsNonEmptyListOf`
  - `allIsListOf` / `allIsNonEmptyListOf`
- Shared `formatMessage()` helper implementing the new message contract for
  custom assertions.
- Re-thrown assertion exceptions now set the previous exception
  (`$previous`) for easier debugging.

### Changed

- Minimum `webmozart/assert` constraint: `~2.5` → `~2.6`.
- Custom URI assertions no longer store the last parse result in static
  state.
- README: exception parameter, message contract, and project scope wording
  updated.

### Fixed

- Detection of a custom exception class name now uses
  `is_a($class, Throwable::class, true)` so string class names are accepted
  correctly.
- Documentation mismatches (`?Throwable $exception = null` vs the real
  string class-name API).

### Removed

- Assertions that moved to `simplesamlphp/xml-common` (e.g. `validNCName`,
  `validQName`, `validDuration`, `validNMToken(s)`, `validHexBinary`,
  `validDateTime`, `notInArray`, …) are no longer advertised here.
- `Assert::getUri()`.

## [3.0.0] - 2025-07-13

### Breaking

- Minimum PHP version is now **8.5**.
- Depends on native `ext-uri` for URI assertions.

## [1.5.0] - 2024-11-19

### Added

- Support for enums in error messages.
- Stricter regexp to disallow newlines at the end of a line.
