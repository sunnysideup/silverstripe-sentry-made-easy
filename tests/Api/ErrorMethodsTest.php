<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Api;

use Exception;
use PHPUnit\Framework\Attributes\BackupStaticProperties;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use PHPUnit\Framework\TestCase;
use SilverStripe\ORM\Connect\Database;
use SilverStripe\ORM\DB;
use Sunnysideup\SentryMadeEasy\Api\ErrorMethods;
use TypeError;

class ErrorMethodsTest extends TestCase
{
    public function testGetMethods(): void
    {
        // Arrange
        $expectedMethods = [
            'exception',
            'databaseError',
            'typeWarning',
            'typeError',
            'deprecatedWarning',
            'deprecatedError',
        ];

        // Act
        $actualMethods = ErrorMethods::getMethods();

        // Assert
        $this->assertSame($expectedMethods, $actualMethods);
    }

    public function testException(): void
    {
        // Arrange
        $expectedMessagePattern = '/^I am testing at \d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/';

        // Act
        try {
            ErrorMethods::exception();
            $this->fail('Exception expected.');
        } catch (Exception $exception) {
            // Assert
            $this->assertMatchesRegularExpression($expectedMessagePattern, $exception->getMessage());
        }
    }

    #[BackupStaticProperties(true)]
    public function testDatabaseErrorExecutesInvalidSql(): void
    {
        // Arrange
        $database = $this->createMock(Database::class);
        $database->expects($this->once())
            ->method('query')
            ->with('SEELECT 1 FROM SiteTree', E_USER_ERROR);
        DB::set_conn($database, DB::CONN_PRIMARY);

        // Act
        ErrorMethods::databaseError();

        // Assert
        $this->assertSame('SEELECT 1 FROM SiteTree', DB::$lastQuery);
    }

    public function testTypeWarningThrowsTypeErrorInStrictMode(): void
    {
        // Arrange
        $expectedMessageFragment = 'strlen()';

        // Act
        try {
            ErrorMethods::typeWarning();
            $this->fail('TypeError expected.');
        } catch (TypeError $exception) {
            // Assert
            $this->assertStringContainsString($expectedMessageFragment, $exception->getMessage());
        }
    }

    public function testTypeError(): void
    {
        // Arrange
        $expectedMessageFragment = 'DateTime';

        // Act
        try {
            ErrorMethods::typeError();
            $this->fail('TypeError expected.');
        } catch (TypeError $exception) {
            // Assert
            $this->assertStringContainsString($expectedMessageFragment, $exception->getMessage());
        }
    }

    #[WithoutErrorHandler]
    public function testDeprecatedWarning(): void
    {
        // Arrange
        if (PHP_VERSION_ID < 80400) {
            $this->markTestSkipped('The Deprecated attribute requires PHP 8.4 or newer.');
        }
        $actualErrors = [];
        set_error_handler(static function (int $severity, string $message) use (&$actualErrors): bool {
            $actualErrors[] = [$severity, $message];
            return true;
        });

        // Act
        try {
            ErrorMethods::deprecatedWarning();
        } finally {
            restore_error_handler();
        }

        // Assert
        $this->assertSame([
            [E_USER_DEPRECATED, 'Method ' . ErrorMethods::class . '::deprecatedWarning() is deprecated, I warn you deprecated'],
        ], $actualErrors);
    }

    #[WithoutErrorHandler]
    public function testDeprecatedError(): void
    {
        // Arrange
        $actualErrors = [];
        set_error_handler(static function (int $severity, string $message) use (&$actualErrors): bool {
            $actualErrors[] = [$severity, $message];
            return true;
        });

        // Act
        try {
            ErrorMethods::deprecatedError();
        } finally {
            restore_error_handler();
        }

        // Assert
        $this->assertSame([[E_USER_DEPRECATED, 'I am deprecated']], $actualErrors);
    }
}
