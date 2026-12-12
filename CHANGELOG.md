# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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
