<?php

declare(strict_types=1);

namespace App\Temporal;

use Lychen\Api\Doctrine\AfterCommit;
use Psr\Log\LoggerInterface;

/**
 * The starts and signals that a change of the database hands to Temporal, sent once it
 * is committed (AfterCommit), so that the activities read it: the triggers
 * (ValidationAreaProposalTrigger, MatchLifecycleTrigger) note them while the change is
 * made. Temporal out of reach then fails no request, as the change is already written:
 * it is logged, and the trigger's next signal-with-start starts the workflow missing.
 */
final readonly class CommittedTemporalCalls
{
    public function __construct(
        private TemporalClient $temporal,
        private LoggerInterface $logger,
        private AfterCommit $afterCommit,
    ) {
    }

    public function start(string $type, string $workflowId, string ...$ids): void
    {
        $this->send('start '.$workflowId, fn () => $this->temporal->start($type, $workflowId, ...$ids));
    }

    public function signalWithStart(string $type, string $workflowId, string $signal, string ...$ids): void
    {
        $this->send($signal.' '.$workflowId, fn () => $this->temporal->signalWithStart($type, $workflowId, $signal, ...$ids));
    }

    /** @param \Closure(): void $send */
    private function send(string $call, \Closure $send): void
    {
        $this->afterCommit->run($call, function () use ($call, $send): void {
            try {
                $send();
            } catch (TemporalUnavailable $exception) {
                $this->logger->error('Temporal did not take "{call}": {message}', [
                    'call' => $call,
                    'message' => $exception->getMessage(),
                    'exception' => $exception,
                ]);
            }
        });
    }
}
