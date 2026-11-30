<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use SilverStripe\Core\Environment;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Core\Injector\InjectorLoader;
use SilverStripe\Core\Kernel;
use Sunnysideup\SentryMadeEasy\Api\SentryConfig;

class SentryConfigTest extends TestCase
{
    private array $originalEnvironment;

    private string|bool|null $originalDsnUrl;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalEnvironment = Environment::getVariables()['env'];
        $dsnUrl = new ReflectionProperty(SentryConfig::class, 'dsnUrl');
        $this->originalDsnUrl = $dsnUrl->getValue();
        $dsnUrl->setValue(null, false);
        InjectorLoader::inst()->pushManifest(new Injector());
        Environment::setEnv('SS_SENTRY_ENVIRONMENT', null);
    }

    protected function tearDown(): void
    {
        InjectorLoader::inst()->popManifest();
        (new ReflectionProperty(SentryConfig::class, 'dsnUrl'))->setValue(null, $this->originalDsnUrl);
        Environment::setVariables(['env' => $this->originalEnvironment]);
        parent::tearDown();
    }

    #[DataProvider('dsnProvider')]
    public function testGetSentryDSN(?string $dsn, ?string $expectedDsn): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_DSN', $dsn);

        // Act
        $actualDsn = SentryConfig::getSentryDSN();

        // Assert
        $this->assertSame($expectedDsn, $actualDsn);
    }

    public function testGetSentryEnvironmentUsesExplicitOverride(): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_ENVIRONMENT', 'custom');
        $kernel = $this->createMock(Kernel::class);
        $kernel->expects($this->never())->method('getEnvironment');
        Injector::inst()->registerService($kernel, Kernel::class);

        // Act
        $actualEnvironment = SentryConfig::getSentryEnvironment();

        // Assert
        $this->assertSame('custom', $actualEnvironment);
    }

    #[DataProvider('kernelEnvironmentProvider')]
    public function testGetSentryEnvironmentFromKernel(string $kernelEnvironment): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_ENVIRONMENT', '');
        $kernel = $this->createMock(Kernel::class);
        $kernel->expects($this->once())->method('getEnvironment')->willReturn($kernelEnvironment);
        Injector::inst()->registerService($kernel, Kernel::class);

        // Act
        $actualEnvironment = SentryConfig::getSentryEnvironment();

        // Assert
        $this->assertSame($kernelEnvironment, $actualEnvironment);
    }

    #[DataProvider('sensitiveDataProvider')]
    public function testCanIncludeSensitiveData(?string $value, bool $expectedResult): void
    {
        // Arrange
        Environment::setEnv('SS_SENTRY_INCLUDE_SENSITIVE_DATA', $value);

        // Act
        $actualResult = SentryConfig::canIncludeSensitiveData();

        // Assert
        $this->assertSame($expectedResult, $actualResult);
    }

    public static function dsnProvider(): iterable
    {
        yield 'valid HTTPS DSN' => ['https://public-key@sentry.example.com/123', 'https://public-key@sentry.example.com/123'];
        yield 'valid HTTP DSN' => ['http://public-key@sentry.example.com/123', 'http://public-key@sentry.example.com/123'];
        yield 'missing DSN' => [null, null];
        yield 'empty DSN' => ['', null];
        yield 'invalid DSN' => ['not a DSN', null];
        yield 'missing public key' => ['https://sentry.example.com/123', null];
        yield 'missing project ID' => ['https://public-key@sentry.example.com', null];
    }

    public static function kernelEnvironmentProvider(): iterable
    {
        yield 'live' => [Kernel::LIVE];
        yield 'dev' => [Kernel::DEV];
    }

    public static function sensitiveDataProvider(): iterable
    {
        yield 'true' => ['true', true];
        yield 'one' => ['1', true];
        yield 'yes' => ['yes', true];
        yield 'on' => ['on', true];
        yield 'uppercase true' => ['TRUE', true];
        yield 'false' => ['false', false];
        yield 'zero' => ['0', false];
        yield 'no' => ['no', false];
        yield 'off' => ['off', false];
        yield 'missing value' => [null, false];
        yield 'empty value' => ['', false];
        yield 'invalid value' => ['invalid', false];
    }
}
