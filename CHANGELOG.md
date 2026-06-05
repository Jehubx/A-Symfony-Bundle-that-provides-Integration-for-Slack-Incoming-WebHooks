# Changelog

## 3.0.0

- Modernized the bundle for PHP 8.1+ and Symfony 6.4/7.0.
- Changed ownership to iXluda-Tech.
- Renamed namespace from `Nexy\SlackBundle` to `IXluda\SlackBundle`.
- Renamed configuration prefix from `nexy_slack` to `ixluda_slack`.
- Added autowiring support for `Nexy\Slack\Client`.
- Replaced Travis CI with GitHub Actions.
- Updated coding standards and quality tools.
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.0.0]
### Added
- nexylan/slack v2 support

### Changed
- PHP strict typing
- Classes are now final

### Removed
- PHP <7.1 support
- Symfony <3.3 support
- nexylan/slack <2 support

## [1.1.2] - 2018-01-18
### Fixed
- Symfony 4 support

## [1.1.1] - 2018-01-17
### Changed
- Now requiring nexylan/slack instead of abandoned maknz/slack.
It will not break anything as the codebase is exactly the same for 1.x.
