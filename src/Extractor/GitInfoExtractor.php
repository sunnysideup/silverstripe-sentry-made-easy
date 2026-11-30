<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Extractor;

final class GitInfoExtractor
{
    private function __construct()
    {
    }

    public static function getGitHeadCommitHash(string $repoDir): ?string
    {
        $gitDir = rtrim($repoDir, '/\\') . DIRECTORY_SEPARATOR . '.git';
        $headFile = $gitDir . DIRECTORY_SEPARATOR . 'HEAD';

        if (!is_readable($headFile)) {
            return null;
        }

        $head = trim((string) file_get_contents($headFile));

        // Detached HEAD: contains the commit hash directly
        if (preg_match('/^[0-9a-f]{40,64}$/i', $head)) {
            return strtolower($head);
        }

        // Branch ref: "ref: refs/heads/main"
        if (str_starts_with($head, 'ref: ')) {
            $refPath = $gitDir . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, substr($head, 5));

            if (is_readable($refPath)) {
                $hash = trim((string) file_get_contents($refPath));
                return preg_match('/^[0-9a-f]{40,64}$/i', $hash) ? strtolower($hash) : null;
            }

            // Fallback: packed refs after `git gc` or `git pack-refs`
            $packedRefsFile = $gitDir . DIRECTORY_SEPARATOR . 'packed-refs';
            $refName = trim(substr($head, 5));

            if (is_readable($packedRefsFile)) {
                $handle = fopen($packedRefsFile, 'rb');
                if ($handle !== false) {
                    while (($line = fgets($handle)) !== false) {
                        $line = trim($line);
                        if ($line === '' || $line[0] === '#' || $line[0] === '^') {
                            continue;
                        }
                        [$hash, $ref] = array_pad(explode(' ', $line, 2), 2, '');
                        if ($ref === $refName && preg_match('/^[0-9a-f]{40,64}$/i', $hash)) {
                            fclose($handle);
                            return strtolower($hash);
                        }
                    }
                    fclose($handle);
                }
            }
        }

        return null;
    }
}
