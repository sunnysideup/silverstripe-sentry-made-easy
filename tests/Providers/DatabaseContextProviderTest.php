<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Providers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SilverStripe\Core\Environment;
use SilverStripe\ORM\Connect\DatabaseException;
use Sunnysideup\SentryMadeEasy\Providers\DatabaseContextProvider;

class DatabaseContextProviderTest extends TestCase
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

    public function testGetContextIncludesSensitiveDataWhenEnabled(): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_INCLUDE_SENSITIVE_DATA', 'true');
        $sql = 'SELECT * FROM Member WHERE Email = ?';
        $parameters = ['private@example.com'];
        $exception = new DatabaseException('Query failed', 0, null, $sql, $parameters);
        $provider = new DatabaseContextProvider();

        // Act
        $actualContext = $provider->getContext($exception);

        // Assert
        $this->assertArrayHasKey('sql', $actualContext);
    }

    #[DataProvider('disabledSensitiveDataProvider')]
    public function testGetContextExcludesSensitiveDataWhenNotEnabled(?string $value): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_INCLUDE_SENSITIVE_DATA', $value);
        $sql = 'SELECT * FROM Member WHERE Email = ?';
        $parameters = ['private@example.com'];
        $exception = new DatabaseException('Query failed', 0, null, $sql, $parameters);
        $provider = new DatabaseContextProvider();

        // Act
        $actualContext = $provider->getContext($exception);

        // Assert
        $this->assertArrayNotHasKey('sql', $actualContext);
    }

    public static function disabledSensitiveDataProvider(): iterable
    {
        yield 'disabled' => ['false'];
        yield 'missing' => [null];
        yield 'empty' => [''];
        yield 'invalid' => ['invalid'];
    }
}
