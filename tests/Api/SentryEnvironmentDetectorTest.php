<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SilverStripe\Core\Environment;
use Sunnysideup\SentryMadeEasy\Api\SentryEnvironmentDetector;

class SentryEnvironmentDetectorTest extends TestCase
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

    #[DataProvider('baseUrlProvider')]
    public function testDetectFromBaseUrl(?string $baseUrl, ?string $expectedEnvironment): void
    {
        // Arrange
        Environment::setEnv('SS_BASE_URL', $baseUrl);
        Environment::setEnv('SS_RELEASE_BRANCH', null);

        // Act
        $actualEnvironment = SentryEnvironmentDetector::detect();

        // Assert
        $this->assertSame($expectedEnvironment, $actualEnvironment);
    }

    #[DataProvider('releaseBranchProvider')]
    public function testDetectFromReleaseBranch(?string $releaseBranch, ?string $expectedEnvironment): void
    {
        // Arrange
        Environment::setEnv('SS_BASE_URL', null);
        Environment::setEnv('SS_RELEASE_BRANCH', $releaseBranch);

        // Act
        $actualEnvironment = SentryEnvironmentDetector::detect();

        // Assert
        $this->assertSame($expectedEnvironment, $actualEnvironment);
    }

    public function testBaseUrlTakesPrecedenceOverReleaseBranch(): void
    {
        // Arrange
        Environment::setEnv('SS_BASE_URL', 'https://dev.example.com');
        Environment::setEnv('SS_RELEASE_BRANCH', 'staging');

        // Act
        $actualEnvironment = SentryEnvironmentDetector::detect();

        // Assert
        $this->assertSame('dev', $actualEnvironment);
    }

    #[DataProvider('fallbackProvider')]
    public function testDetectFromReleaseBranchWhenBaseUrlIsUnrecognised(
        string $baseUrl,
        string $releaseBranch,
        string $expectedEnvironment
    ): void
    {
        // Arrange
        Environment::setEnv('SS_BASE_URL', $baseUrl);
        Environment::setEnv('SS_RELEASE_BRANCH', $releaseBranch);

        // Act
        $actualEnvironment = SentryEnvironmentDetector::detect();

        // Assert
        $this->assertSame($expectedEnvironment, $actualEnvironment);
    }

    public static function baseUrlProvider(): iterable
    {
        yield 'HTTP subdomain: dev' => ['http://dev.example.com', 'dev'];
        yield 'HTTPS subdomain: dev' => ['https://dev.example.com', 'dev'];
        yield 'HTTPS subdomain: develop' => ['https://develop.example.com', 'dev'];
        yield 'HTTPS subdomain: development' => ['https://development.example.com', 'dev'];
        yield 'HTTPS subdomain: devel' => ['https://devel.example.com', 'dev'];
        yield 'HTTPS subdomain: test' => ['https://test.example.com', 'test'];
        yield 'HTTPS subdomain: testing' => ['https://testing.example.com', 'test'];
        yield 'HTTPS subdomain: tst' => ['https://tst.example.com', 'test'];
        yield 'HTTPS subdomain: stage' => ['https://stage.example.com', 'stage'];
        yield 'HTTPS subdomain: staging' => ['https://staging.example.com', 'stage'];
        yield 'HTTPS subdomain: stg' => ['https://stg.example.com', 'stage'];
        yield 'missing URL' => [null, null];
        yield 'empty URL' => ['', null];
        yield 'unknown subdomain' => ['https://www.example.com', null];
        yield 'no subdomain' => ['https://example.com', null];
        yield 'unsupported URL scheme' => ['ftp://dev.example.com', null];
        yield 'invalid URL' => ['not a URL', null];
        yield 'subdomain is case-sensitive' => ['https://DEV.example.com', null];
    }

    public static function releaseBranchProvider(): iterable
    {
        yield 'dev' => ['dev', 'dev'];
        yield 'develop' => ['develop', 'dev'];
        yield 'development' => ['development', 'dev'];
        yield 'devel' => ['devel', 'dev'];
        yield 'test' => ['test', 'test'];
        yield 'testing' => ['testing', 'test'];
        yield 'tst' => ['tst', 'test'];
        yield 'stage' => ['stage', 'stage'];
        yield 'staging' => ['staging', 'stage'];
        yield 'stg' => ['stg', 'stage'];
        yield 'missing branch' => [null, null];
        yield 'empty branch' => ['', null];
        yield 'unknown branch' => ['main', null];
        yield 'branch is case-sensitive' => ['DEVELOP', null];
    }

    public static function fallbackProvider(): iterable
    {
        yield 'unknown subdomain falls back to branch' => ['https://www.example.com', 'testing', 'test'];
        yield 'invalid URL falls back to branch' => ['not a URL', 'develop', 'dev'];
        yield 'empty URL falls back to branch' => ['', 'stg', 'stage'];
    }
}
