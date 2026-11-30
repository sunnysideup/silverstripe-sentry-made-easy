# Contributing to Sentry made easy module

Please read the
[generic write up for contributing](https://docs.silverstripe.org/en/4.0/contributing/)
on silverstripe.org for some general information.  In practice,
we would be stoked with any feedback / help you can provide.

## Running tests

Install the development dependencies and run PHPUnit:

```sh
composer install
composer test
```

The unit tests do not require a database or Sentry credentials. Tests live in
`tests/` and use the `Sunnysideup\SentryMadeEasy\Tests` namespace.

To run a single test class:

```sh
composer test -- --filter TagAttacherTest
```

## Copyright

By supplying code to this module in any form you agree to assign
copyright of that code to Sunny Side Up Limited, on the condition
that Sunny Side Up Limited releases that code under a form of open
source license.
