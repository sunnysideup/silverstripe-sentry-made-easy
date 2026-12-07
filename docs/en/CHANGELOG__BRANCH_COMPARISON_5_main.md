# Breaking changes: 5 -> main

Compared: `5` (464bc19) -> `main` (01af11e), generated 2026-12-07.

## Summary

The module no longer wraps `phptek/sentry`; it now ships its own Monolog handler built on `sentry/sentry` ^4, and requires PHP 8.3 and Silverstripe framework 6.3.10+. Configuration, environment variable and package requirements all changed.

## Breaking changes

### PHP

- `PhpTek\Sentry\Handler\SentryHandler` and `PhpTek\Sentry\Adaptor\SentryAdaptor` (from `phptek/sentry`) are no longer configured or used. Any project code, config or injector overrides that reference them stop working. Migrate to `Sunnysideup\SentryMadeEasy\SentryHandler` and the new `Sunnysideup\SentryMadeEasy\Api\SentryConfig` class.
- Settings previously set via the `PhpTek\Sentry` config (such as `log_level` and `opts`) are no longer read. Client options are now passed as the third constructor argument of `SentryHandler` (`$options`) and the level as the first (`level`, default `error`). Re-apply custom settings through Injector config on `Sunnysideup\SentryMadeEasy\SentryHandler`.
- Sentry events now come from a new handler with different behaviour (default integrations disabled, a custom set of tags, request data, user and git info). Event contents, tags and grouping in Sentry may differ from before. Request body data and SQL details are only sent when `SS_SENTRY_INCLUDE_SENSITIVE_DATA` is true.

### Configuration

- Environment variable renamed: `SS_SENTRY_DNS` (a typo) is now `SS_SENTRY_DSN`. The config only activates when `SS_SENTRY_DSN` is set. Rename the variable in your `.env`, otherwise Sentry stays silent.
- `_config/sentry.yml` now runs after `logging` and `cli-config` instead of `sentry-config` (a `phptek/sentry` config block). The module now registers handlers through Injector on `Psr\Log\LoggerInterface` and on the Symfony `EventDispatcherInterface.sake`. Projects that rely on the old `After: sentry-config` ordering or customised the old config need to adapt.
- New optional env vars: `SS_SENTRY_ENVIRONMENT`, `SS_SENTRY_RELEASE`, `SS_SENTRY_INCLUDE_SENSITIVE_DATA`.

### Composer

- Removed `phptek/sentry` (^5.0). Anything in your project that relied on it being installed transitively will break. Require it directly if you still need it.
- Added `sentry/sentry` ^4.
- `silverstripe/framework` raised from ^5.0 to ^6.3.10. Silverstripe 5 sites cannot install this branch.
- Added `php` ^8.3 as a requirement (PHP 8.3 minimum).
