# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.0] - 2026-12-22

### Changed

-   The minimum PHP version is 8.5 and the oldest supported `psr/http-message` release is 2.0. Composer keeps projects on older PHP versions on 1.1.
-   The classes are now wrappers around [psr-components/http-message](https://github.com/psr-components/http-message), which does the work. Their names, methods, constructor parameters and public properties are unchanged. New code should use psr-components directly; this package remains as a transition layer.
-   Invalid status codes, methods, header names and values, request targets and protocol versions throw psr-components' `InvalidArgumentException` subclasses instead of being accepted.
-   `Uri` normalises as PSR-7 requires: it lowercases the scheme and host, percent-encodes user info and characters a path, query or fragment can't hold (`filter[status]=active` reads back as `filter%5Bstatus%5D=active`), and reports a scheme's default port as `null` (`http://localhost:80` has no port), through the getters and the public properties alike. A URI with a host but no scheme renders as `//host`.
-   Header values are trimmed of surrounding whitespace, and header names that differ only in case share one entry, under the first spelling used.
-   A `Headers` collection passed to a constructor is copied; changing it afterwards no longer changes the message.
-   A `UriInterface` given to `Request`, `withUri()` or `RequestFactory::createRequest()` must answer `getHost()`; a mock that stubs only `__toString()` now fails.

### Fixed

-   A copy returned by `withHeader()`, `withAddedHeader()`, `withHeaders()` or `withoutHeader()` no longer changes the headers of the message it was made from.

## [1.1.0] - 2026-12-12

### Added

-   Support for `psr/http-message` 2.

### Changed

-   The minimum PHP version is 8.2.
-   The oldest supported `psr/http-message` release is 1.1.
-   Methods declare the parameter types of the PSR-7 interfaces. An argument of the wrong type raises a `TypeError` where a method threw an `InvalidArgumentException` before.

### Fixed

-   `Uri::withPort(null)` removes the port and no longer throws an `InvalidArgumentException`.
-   `Stream::read(0)` returns an empty string and no longer raises a `ValueError`.

## [1.0.0] - 2023-27-03

### Added

-   First release.
