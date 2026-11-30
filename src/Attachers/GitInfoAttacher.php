<?php

declare(strict_types=1);

namespace Sunnysideup\SentryMadeEasy\Attachers;

use Exception;
use Sentry\Event;
use Sentry\EventHint;
use Sunnysideup\SentryMadeEasy\Extractor\GitInfoExtractor;

class GitInfoAttacher implements Attacher
{
    public function attach(Event $event, EventHint $eventHint): void
    {
        try {
            $sha = GitInfoExtractor::getGitHeadCommitHash(BASE_PATH);
            if ((string) $sha === '') {
                return;
            }
            $sha = substr($sha, 0, 7);
        } catch (Exception) {
            // swallow exception
            return;
        }

        $event->setTag('git.commit', $sha);
    }

    public function attachWithContext(Event $event, EventHint $eventHint, array &$context): void
    {
        // nothing to do
    }
}
