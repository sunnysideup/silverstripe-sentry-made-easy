<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Tests\Extractor;

use PHPUnit\Framework\TestCase;
use Sunnysideup\SentryMadeEasy\Extractor\GitInfoExtractor;

class GitInfoExtractorTest extends TestCase
{
    public function testGitHeadCommitHashMatchesGitRevParse(): void
    {
        // Arrange
        $repoDir = dirname(__DIR__, 2);
        $output = [];
        $exitCode = 0;

        exec('git -C ' . escapeshellarg($repoDir) . ' rev-parse HEAD 2>&1', $output, $exitCode);
        if ($exitCode !== 0) {
            $this->markTestSkipped('Unable to determine Git HEAD: ' . implode("\n", $output));
        }
        $expectedHash = trim(implode("\n", $output));

        // Act
        $actualHash = GitInfoExtractor::getGitHeadCommitHash($repoDir);

        // Assert
        $this->assertSame($expectedHash, $actualHash);
    }
}
