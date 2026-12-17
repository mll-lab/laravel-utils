# Changelog

## [10.28.0](https://github.com/mll-lab/laravel-utils/compare/v10.27.0...v10.28.0) (2026-12-17)

### Features

* check in Artisan commands as Sentry crons ([#75](https://github.com/mll-lab/laravel-utils/issues/75)) ([722d02a](https://github.com/mll-lab/laravel-utils/commit/722d02a91a6041f30a36010918d4fbb5e448b698))

## [10.27.0](https://github.com/mll-lab/laravel-utils/compare/v10.26.0...v10.27.0) (2026-12-16)

### Features

* log outgoing HTTP requests ([#73](https://github.com/mll-lab/laravel-utils/issues/73)) ([4aadeb9](https://github.com/mll-lab/laravel-utils/commit/4aadeb9b5b44b7d9d0b88b858f2c922665b40842))

## [10.26.0](https://github.com/mll-lab/laravel-utils/compare/v10.25.2...v10.26.0) (2026-12-16)

### Features

* forbid Guzzle clients in favor of the Http facade or Saloon ([#70](https://github.com/mll-lab/laravel-utils/issues/70)) ([e8e65ce](https://github.com/mll-lab/laravel-utils/commit/e8e65cea52cabda026ec0139926b65e0bf9c8bfa))

## [10.25.2](https://github.com/mll-lab/laravel-utils/compare/v10.25.1...v10.25.2) (2026-12-10)

### Bug Fixes

* leave flattenOnce() of an unconstrained template to the PHPDoc type ([#69](https://github.com/mll-lab/laravel-utils/issues/69)) ([998b239](https://github.com/mll-lab/laravel-utils/commit/998b23957f024619b155946363f1788e4a47bcd2))

## [10.25.1](https://github.com/mll-lab/laravel-utils/compare/v10.25.0...v10.25.1) (2026-12-10)

### Bug Fixes

* infer CollectionUtils::flattenOnce() types for non-final, non-iterable elements ([#66](https://github.com/mll-lab/laravel-utils/issues/66)) ([cb8d06f](https://github.com/mll-lab/laravel-utils/commit/cb8d06fbbfcce176cb34f81120a08c7a2f8e3320))

## [10.25.0](https://github.com/mll-lab/laravel-utils/compare/v10.24.0...v10.25.0) (2026-12-10)

### Features

* add typed env getters ([#68](https://github.com/mll-lab/laravel-utils/issues/68)) ([41e13ea](https://github.com/mll-lab/laravel-utils/commit/41e13ea56b8f93733a5db46d16bfff899da159cf))

## [10.24.0](https://github.com/mll-lab/laravel-utils/compare/v10.23.0...v10.24.0) (2026-12-08)

### Features

* time out RobustQueueableMailable attempts after 60 seconds regardless of the worker ([#64](https://github.com/mll-lab/laravel-utils/issues/64)) ([9f82347](https://github.com/mll-lab/laravel-utils/commit/9f8234780bd86d4c80758ebae8a5030de28e1a49))

## [10.23.0](https://github.com/mll-lab/laravel-utils/compare/v10.22.0...v10.23.0) (2026-12-02)

### Features

* add CollectionUtils::fromValues ([#63](https://github.com/mll-lab/laravel-utils/issues/63)) ([f12f099](https://github.com/mll-lab/laravel-utils/commit/f12f099da255b4af79401c0daffb9b54033644a2))

## [10.22.0](https://github.com/mll-lab/laravel-utils/compare/v10.21.0...v10.22.0) (2026-11-18)

### Features

* run a configured transition when setting the current state again ([2f76b54](https://github.com/mll-lab/laravel-utils/commit/2f76b5402a00d3384ca9cdb4bb7b48d303cc64e2))

## [10.21.0](https://github.com/mll-lab/laravel-utils/compare/v10.20.0...v10.21.0) (2026-11-17)

### Features

* forbid untyped config reads in favor of typed getters ([#62](https://github.com/mll-lab/laravel-utils/issues/62)) ([945d5d7](https://github.com/mll-lab/laravel-utils/commit/945d5d73d8f92ca4e41500e393f0f7f5ba67574c))

## [10.20.0](https://github.com/mll-lab/laravel-utils/compare/v10.19.0...v10.20.0) (2026-11-16)

### Features

* forbid Collection::concat() in favor of spread construction ([#61](https://github.com/mll-lab/laravel-utils/issues/61)) ([ab68258](https://github.com/mll-lab/laravel-utils/commit/ab68258f6f15f1aac3a08dcd77039f5994bb9db9))

## [10.19.0](https://github.com/mll-lab/laravel-utils/compare/v10.18.1...v10.19.0) (2026-11-16)

### Features

* forbid resolve() in favor of app() ([#60](https://github.com/mll-lab/laravel-utils/issues/60)) ([7b355fb](https://github.com/mll-lab/laravel-utils/commit/7b355fb31276162d1335eb1900d9524306f80c75))

## [10.18.1](https://github.com/mll-lab/laravel-utils/compare/v10.18.0...v10.18.1) (2026-11-16)

### Bug Fixes

* allow calling Queueable methods such as afterCommit() on mailables ([#59](https://github.com/mll-lab/laravel-utils/issues/59)) ([8c4e481](https://github.com/mll-lab/laravel-utils/commit/8c4e4812bd92d73ec6472c7b434f9882c7043d41))

## [10.18.0](https://github.com/mll-lab/laravel-utils/compare/v10.17.0...v10.18.0) (2026-11-13)

### Features

* retry RobustQueueableMailable for a day ([#57](https://github.com/mll-lab/laravel-utils/issues/57)) ([b4f45e9](https://github.com/mll-lab/laravel-utils/commit/b4f45e9bfb6b66865365fde3761289ac50753903))

## [10.17.0](https://github.com/mll-lab/laravel-utils/compare/v10.16.0...v10.17.0) (2026-11-13)

### Features

* forbid passing arguments to Model::factory() ([#58](https://github.com/mll-lab/laravel-utils/issues/58)) ([2591c65](https://github.com/mll-lab/laravel-utils/commit/2591c6550d85aae44664625933f2a8a3863078d4))

## [10.16.0](https://github.com/mll-lab/laravel-utils/compare/v10.15.0...v10.16.0) (2026-11-13)

### Features

* add RobustQueueableMailable and forbid Laravel notifications via PHPStan rules ([#56](https://github.com/mll-lab/laravel-utils/issues/56)) ([c5f052d](https://github.com/mll-lab/laravel-utils/commit/c5f052db0ded15a6e884e9eeb5a48138d300f551))

## [10.15.0](https://github.com/mll-lab/laravel-utils/compare/v10.14.0...v10.15.0) (2026-11-04)

### Features

* allow php-utils v7 ([#54](https://github.com/mll-lab/laravel-utils/issues/54)) ([afa852d](https://github.com/mll-lab/laravel-utils/commit/afa852d9b9f1b4c52633652b8bb442f953e725b8))

## [10.14.0](https://github.com/mll-lab/laravel-utils/compare/v10.13.1...v10.14.0) (2026-07-14)

### Features

* forbid string-keyed collection operations via PHPStan rules ([#41](https://github.com/mll-lab/laravel-utils/issues/41)) ([c083ad5](https://github.com/mll-lab/laravel-utils/commit/c083ad56d98468d8b3f40d5bc1850f55c6550e8e))

## [10.13.1](https://github.com/mll-lab/laravel-utils/compare/v10.13.0...v10.13.1) (2026-07-07)

### Bug Fixes

* constrain laravel/framework in CI matrix to prevent version mismatch ([#49](https://github.com/mll-lab/laravel-utils/issues/49)) ([46d3867](https://github.com/mll-lab/laravel-utils/commit/46d3867a1ca4aa1fa1db2d164570b528a736c7ec))

## [10.13.0](https://github.com/mll-lab/laravel-utils/compare/v10.12.2...v10.13.0) (2026-04-27)

### Features

* add command to refresh stale queue job timeouts ([#43](https://github.com/mll-lab/laravel-utils/issues/43)) ([58dd21a](https://github.com/mll-lab/laravel-utils/commit/58dd21a5a29b77f54c16c966e8eaa912d594f612))

## [10.12.2](https://github.com/mll-lab/laravel-utils/compare/v10.12.1...v10.12.2) (2026-04-24)

### Bug Fixes

* migrate:check failing when no --path option is provided ([#47](https://github.com/mll-lab/laravel-utils/issues/47)) ([eb8088f](https://github.com/mll-lab/laravel-utils/commit/eb8088ff26d415c852dbf1284f3bc026d4dfbbb1))

## [10.12.1](https://github.com/mll-lab/laravel-utils/compare/v10.12.0...v10.12.1) (2026-04-24)

### Bug Fixes

* respect ConditionalMigration::shouldRun() in pretend mode ([#45](https://github.com/mll-lab/laravel-utils/issues/45)) ([5cb791d](https://github.com/mll-lab/laravel-utils/commit/5cb791d2979471eeef2edf135202fd6d33cd5fdc))

## v10.12.0

### Added

- Add `migrate:check` command that is aware of `ConditionalMigration` https://github.com/mll-lab/laravel-utils/pull/44

## v10.11.0

### Added

- Allow `mll-lab/php-utils` v6 https://github.com/mll-lab/laravel-utils/pull/42

## v10.10.0

### Added

- Forbid eager-loading on single Model instances https://github.com/mll-lab/laravel-utils/pull/40

## v10.9.0

### Added

- Force usage of `Illuminate\Database\Eloquent\Relations\HasOneOrMany::chaperone()` over its alias `inverse()` via PHPStan rule https://github.com/mll-lab/laravel-utils/pull/39

## v10.8.0

### Changed

- Respect `Transition::canTransition()` in `IsStateManager::$canTransitionTo` https://github.com/mll-lab/laravel-utils/pull/38

## v10.7.0

### Added

- Disallow `Illuminate\Testing\TestResponse::dump()` via PHPStan rule

## v10.6.0

### Added

- Support `thecodingmachine/safe` version 3

## v10.5.0

### Added

- Disallow `Illuminate\Support\Carbon` via PHPStan rule

## v10.4.1

### Changed

- Improve `TransitionNotFound` exception message

## v10.4.0

### Added

- Disallow `getenv()` via PHPStan rule

## v10.3.0

### Added

- Disallow `Illuminate\Database\Eloquent\Model::update()` via PHPStan rule

## v10.2.1

### Fixed

- Allow `Illuminate\Database\Eloquent\Builder::create()` without attributes in PHPStan rule

## v10.2.0

### Added

- Disallow `Illuminate\Support\Collection::flatten()` via PHPStan rule

## v10.1.0

### Added

- Register rules as a PHPStan extension
- Support Laravel 12

## v10.0.0

### Removed

- Drop support for Laravel 9 and 10

### Added

- Add Collection macro `interpose` and `CollectionUtils::flattenOnce`

### Fixed

- Handle empty coordinates in `CoordinatesCast`
- Open class `StateMachine` for inheritance

## v9.0.0

### Changed

- Support multiple `StateManager` classes by configuring the `StateManager`-Model in `StateConfig` and the column name in `StateManager`-Model

### Removed

- Drop support for PHP 8.1

## v8.0.1

### Fixed

- Omit tests from composer package

## v8.0.0

### Changed

- Throw `DuplicateTransitionException` on duplicate state transitions in `StateConfig`

## v7.0.0

### Added

- Add `MLL\LaravelUtils\ModelStates\MermaidStateConfigValidator`

### Removed

- Remove `MLL\LaravelUtils\ModelStates\HasStateManager::generateMermaidGraphAsString`

## v6.0.0

### Changed

- BREAKING CHANGE: `MLL\LaravelUtils\Casts\CoordinatesCast` requires class-string of `MLL\Utils\Microplate\CoordinateSystem` as a parameter

### Removed

- Remove `MLL\LaravelUtils\Casts\Coordinates96Well`

## v5.8.0

### Added

- Add `MLL\LaravelUtils\Casts\CoordinatesCast`

## v5.7.0

### Added

- Support `mll-lab/php-utils` 5

## v5.6.0

### Added

- Support `mll-lab/php-utils` 4

## v5.5.0

### Added

- Support `mll-lab/php-utils` 3

## v5.4.0

### Added

- Add artisan command `laravel-utils:dispatch-job`

## v5.3.0

### Added

- Support `mll-lab/php-utils` 2

## v5.2.1

### Fixed

- Handle `null` in `UnsignedInt` cast

## v5.2.0

### Added

- Round floats in `UnsignedInt` cast

## v5.1.0

### Added

- Add `UnsignedInt` cast

## v5.0.0

### Added

- Add `MLL\LaravelUtils\Casts\Coordinates96Well` from `mll-lab/microplate`

### Changed

- Require `mll-lab/php-utils`

## v4.12.1

### Changed

- Remove unused dependency `nesbot/carbon`

## v4.12.0

### Changed

- Make `php artisan send-test-mail` option `--from` optional

## v4.11.0

### Added

- Support Laravel 11

## v4.10.0

### Added

- Add option `--reply-to` to `php artisan send-test-mail`

## v4.9.0

### Changed

- Limit `ExponentialBackoff` to specifying just `$backoff`

## v4.8.0

### Added

- Allow specifying mailer in `php artisan send-test-mail`

## v4.7.0

### Added

- Add command `send-test-mail`

## v4.6.0

### Added

- Allow calling `->change()` on an enum column definition when using migrations

## v4.5.0

### Changed

- Use single line PHPDoc in `factory.stub`

## v4.4.0

### Added

- Support Laravel 10
- Integrate `mll-lab/laravel-strict-stubs`

## v4.3.0

### Added

- Support `thecodingmachine/safe:^2`

## v4.2.0

### Added

- Add trait `ExponentialBackoff` for queue jobs

## v4.1.0

### Changed

- Add `TransitionDirection` and visibility method for `Transition`-class

## v4.0.0

### Added

- Add conditional migrations

### Removed

- Drop support for Laravel 8

### Changed

- Use union and intersection types in `ModelStates`

## v3.0.0

### Changed

- Define `Transition::$model` as union type `HasStateManagerInterface&Model`

## v2.0.0

### Removed

- Drop PHP 7.4 and PHP 8.0 support

### Changed

- Bump minimum requirements to ensure PHP 8.2 compatibility

### Added

- Add state support for models in a morphed table

## v1.0.0

### Added

- Add `Autoincrement`
