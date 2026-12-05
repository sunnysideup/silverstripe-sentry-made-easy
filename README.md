# Silverstripe Sentry made easy module
[![Tests](https://github.com/sunnysideup/silverstripe-sentry-made-easy/actions/workflows/tests.yml/badge.svg)](https://github.com/sunnysideup/silverstripe-sentry-made-easy/actions/workflows/tests.yml)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-sentry-made-easy/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-sentry-made-easy/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-sentry-made-easy/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-sentry-made-easy?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/sentry-made-easy/version)](https://packagist.org/packages/sunnysideup/sentry-made-easy)
[![License](https://poser.pugx.org/sunnysideup/sentry-made-easy/license)](https://packagist.org/packages/sunnysideup/sentry-made-easy)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/sentry-made-easy/d/monthly)](https://packagist.org/packages/sunnysideup/sentry-made-easy)


## TL;DR

### Getting Started

1. Create a new Sentry project

2. Set the DSN to the `SS_SENTRY_DSN` variable in the `.env` file

   ```env
   SS_SENTRY_DSN="https://your-key@your-host.ingest.sentry.io/your-project-id"
   ```

### Customisation

- `SS_ENVIRONMENT_TYPE` sets the environment type (also used by SilverStripe)
- `SS_SENTRY_ENVIRONMENT` overrides `SS_ENVIRONMENT_TYPE`, can be used to provide more granular environment type e.g. `production` or `staging`
- `SS_SENTRY_RELEASE` sets the release tag
- `SS_SENTRY_INCLUDE_SENSITIVE_DATA` allows logging the request body, the full SQL string and the command-line string if it is set to `true`

If `SS_SENTRY_ENVIRONMENT` is not set and `SS_ENVIRONMENT_TYPE` is `test`, the environment type will be determined heuristically, which may not be accurate.

### Examples

```env
SS_SENTRY_DSN="https://your-key@your-host.ingest.sentry.io/your-project-id"
SS_SENTRY_ENVIRONMENT="production"
SS_SENTRY_RELEASE="1.0.0"
SS_SENTRY_INCLUDE_SENSITIVE_DATA="false"
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/sentry-made-easy
```

### Configuration

Just set the `SS_SENTRY_DSN` variable to your DSN in the `.env` file:

```env
SS_SENTRY_DSN="https://your-key@your-host.ingest.sentry.io/your-project-id"
```

For more information, see the [TL;DR](#tldr) section above.

## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
