# Upgrading

## 3.x → 4.0

### 1. Custom assertion messages are literals

**Before (3.x):** a non-empty `$message` was used as a `sprintf` format and the
library inserted the failing value:

```php
Assert::validURI($value, 'Bad attribute name: %s');
// → "Bad attribute name: http://…"
```

**After (4.0):** a non-empty `$message` is thrown as-is. Placeholders are
**not** filled:

```php
Assert::validURI($value, 'Bad attribute name: %s');
// → "Bad attribute name: %s"   // literal
```

#### What to do

- Prefer the default message when you have no extra context:

  ```php
  Assert::validURI($value);
  ```

- If you need a custom message, build the full string yourself:

  ```php
  Assert::validURI($value, "Attribute name `{$name}` is not a valid URI");
  ```

- Do **not** pass a format string expecting the library to substitute values.

This applies to **custom assertions only** (`validBase64`, `validURI`,
`validURL`, `validURN`). Methods that are pure wrappers around
`webmozart/assert` still treat `$message` as a sprintf format. Never put
untrusted data into those messages either (CWE-134).

### 2. URI assertions return objects, not strings

| Method     | 3.x return | 4.0 return                          |
|------------|------------|-------------------------------------|
| `validURN` | `string`   | `\Uri\Rfc3986\Uri`                  |
| `validURL` | `string`   | `\Uri\WhatWg\Url`                   |
| `validURI` | `string`   | `\Uri\Rfc3986\Uri\|\Uri\WhatWg\Url` |

#### Before

```php
$path = Assert::validURI($value); // string
```

#### After

```php
$uri = Assert::validURI($value);  // Uri|Url
$path = $uri->getPath();          // or cast/use as needed
```

If you only needed the original string, keep it yourself:

```php
Assert::validURI($value); // assert only
// $value is still the string you passed in
```

### 3. `Assert::getUri()` removed

There is no longer a static “last parsed URI” side channel.

#### Before

```php
Assert::validURI($value);
$uri = Assert::getUri();
```

#### After

```php
$uri = Assert::validURI($value);
```

### 4. Exception parameter (docs only)

Behaviour is unchanged: the last argument may be a **class name string** of a
`Throwable` (typically a subclass of `AssertionFailedException`).

```php
Assert::string($value, '', MyDomainException::class);
```

The README previously showed `?Throwable $exception = null`, which was
incorrect. Update any local docs or stubs that copied that signature.

### 5. Dependency bump

- `webmozart/assert`: `~2.5` → `~2.6`

New upstream assertions available through this wrapper include `isListOf` and
`isNonEmptyListOf` (plus `nullOr*` / `all*` variants).

---

### Checklist for application code

- [ ] Search for `Assert::validURI|validURL|validURN` and adjust for object returns.
- [ ] Remove any use of `Assert::getUri()`.
- [ ] Search for custom messages that still contain `%s` / `%2$s` intended for
      library substitution on `validBase64` / `validURI` / `validURL` / `validURN`.
- [ ] Run the test suite under PHP 8.5+ with `ext-uri` enabled.

## 2.x → 3.0

### Dependency bump

- `php`:  `^8.3` → `^8.5`
- `webmozart/assert`: `~2.1` → `~2.5`

New upstream assertion available through this wrapper include `keysExist`
 (plus `nullOr*` / `all*` variants).

---

### Checklist for application code

- [ ] Run the test suite under PHP 8.5+.

## 1.x → 2.0

### 1. Methods that left this package

XML/schema-oriented helpers (`validNCName`, `validQName`, `validDuration`,
`validNMToken`, `validNMTokens`, `validHexBinary`, `validDateTime`,
`notInArray`, …) live in **`simplesamlphp/xml-common`**. Import them from
there if you still need them.

---

### Checklist for application code

- [ ] Confirm you do not rely on assertions that moved to `xml-common`.
