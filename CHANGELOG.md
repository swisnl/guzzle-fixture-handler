# Changelog

All notable changes to `swisnl/guzzle-fixture-handler` will be documented in this file.

Updates should follow the [Keep a CHANGELOG](http://keepachangelog.com/) principles.

## Unreleased

- Nothing

## [4.0.0] - 2026-12-16

### Added
- Added support for Guzzle 8.

### Changed
- `Swis\Guzzle\Fixture\Handler` no longer extends `GuzzleHttp\Handler\MockHandler`, as it is final in Guzzle 8. It now wraps a `MockHandler` instance and keeps the same public API (`append`, `getLastRequest`, `getLastOptions`, `count` and `reset`), but `instanceof MockHandler` checks no longer pass.
- Bumped minimum versions to `guzzlehttp/guzzle` 7.4.5, `guzzlehttp/psr7` 2.4.5 and `swisnl/php-http-fixture-client` 3.3.0 (which casts scalar header values in fixtures to strings, as Guzzle PSR-7 3.x only accepts string header values).

### Removed
- Dropped PHP 7.4 support, as required by `swisnl/php-http-fixture-client` 3.3.
- Dropped Guzzle 6 support.
- Removed `http-interop/http-factory-guzzle` dependency, as Guzzle PSR-7 2.x+ provides PSR-17 factories itself.

## [3.0.0] - 2022-01-10

### Changed
- Bumped swisnl/php-http-fixture-client to v3. Please see [changelog](https://github.com/swisnl/php-http-fixture-client/blob/master/CHANGELOG.md#300---2022-01-10) for all (breaking) changes.

### Removed
- Dropped PHP <7.4 support.

## [2.3.0] - 2021-07-12

### Added
- PHP 8 support

### Removed
- Dropped PHP <7.2 support

## [2.2.0] - 2020-07-01

### Added
- Added support for Guzzle 7 [#2](https://github.com/swisnl/guzzle-fixture-handler/pull/2)

## [2.1.0] - 2018-10-05

### Added
- Added strict mode [#3](https://github.com/swisnl/php-http-fixture-client/pull/3)

## [2.0.0] - 2018-09-05

This release changes the way URIs with GET-params are resolved to fixtures. GET-params are now separated with `&` and key/value pairs are combined with `=` instead of `-`. Besides that, more characters are allowed in the filename. Please see the updated [README](https://github.com/swisnl/php-http-fixture-client/blob/master/README.md) and pull request [#2](https://github.com/swisnl/php-http-fixture-client/pull/2) for more information.

### Changed
- Changed logic for converting GET-params to a filename [#2](https://github.com/swisnl/php-http-fixture-client/pull/2)

## [1.0.1] - 2018-02-09

### Fixed
- Fixed namespace of HandlerTest.

## [1.0.0] - 2018-02-09

Initial release.
