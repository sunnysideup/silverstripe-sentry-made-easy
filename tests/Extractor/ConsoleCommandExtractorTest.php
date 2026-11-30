<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Extractor;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SilverStripe\Core\Environment;
use Sunnysideup\SentryMadeEasy\Extractor\ConsoleCommandExtractor;
use Symfony\Component\Console\Input\StringInput;

class ConsoleCommandExtractorTest extends TestCase
{
    private array $originalEnvironment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalEnvironment = Environment::getVariables()['env'];
    }

    protected function tearDown(): void
    {
        Environment::setVariables(['env' => $this->originalEnvironment]);
        parent::tearDown();
    }

    public function testGetCommandIncludesFullInputWhenSensitiveDataIsEnabled(): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_INCLUDE_SENSITIVE_DATA', 'true');
        $input = new StringInput('custom:command private-value --token=secret');
        $expectedCommand = (string) $input;

        // Act
        $actualCommand = ConsoleCommandExtractor::getCommand($input);

        // Assert
        $this->assertSame($expectedCommand, $actualCommand);
    }

    #[DataProvider('sanitisedCommandProvider')]
    public function testGetCommandSanitisesInputWhenSensitiveDataIsDisabled(string $command, ?string $expectedCommand): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_INCLUDE_SENSITIVE_DATA', 'false');
        $input = new StringInput($command);

        // Act
        $actualCommand = ConsoleCommandExtractor::getCommand($input);

        // Assert
        $this->assertSame($expectedCommand, $actualCommand);
    }

    public static function sanitisedCommandProvider(): iterable
    {
        yield 'dev command without arguments or options' => ['dev/build private-value --token=secret', 'dev/build'];
        yield 'tasks command without arguments or options' => ['tasks private-value --token=secret', 'tasks'];
        yield 'unrecognised command' => ['custom:command private-value --token=secret', null];
        yield 'empty input' => ['', null];
    }
}
