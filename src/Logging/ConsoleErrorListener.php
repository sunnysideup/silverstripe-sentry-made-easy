<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Logging;

use Psr\Log\LoggerInterface;
use Sunnysideup\SentryMadeEasy\Extractor\ConsoleCommandExtractor;
use Symfony\Component\Console\Event\ConsoleErrorEvent;

/**
 * Console catches command exceptions before PHP's exception handler can log them.
 */
class ConsoleErrorListener
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function __invoke(ConsoleErrorEvent $event): void
    {
        $error = $event->getError();
        $command = ConsoleCommandExtractor::getCommand($event->getInput());
        $context = ['exception' => $error];

        if ($command !== null) {
            $context['tags']['command'] = $command;
        }

        $this->logger->error($error->getMessage(), $context);
    }
}
