<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Extractor;

use Sunnysideup\SentryMadeEasy\Api\SentryConfig;
use Symfony\Component\Console\Input\InputInterface;

final class ConsoleCommandExtractor
{
    private const array COMMAND_PREFIXES = ['dev/', 'tasks'];

    private function __construct()
    {
    }

    public static function getCommand(InputInterface $input): ?string
    {
        if (SentryConfig::canIncludeSensitiveData()) {
            return (string) $input;
        }

        $command = $input->getFirstArgument();

        if ($command !== null) {
            foreach (self::COMMAND_PREFIXES as $prefix) {
                if (str_starts_with($command, $prefix)) {
                    return $command;
                }
            }
        }

        return null;
    }
}
