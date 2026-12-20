<?php

declare(strict_types=1);

namespace App\Temporal;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\ResetInterface;

/**
 * The starts and signals that a change of the database hands to Temporal, sent once it
 * is committed (Doctrine's postFlush), so that the activities read it: the triggers
 * (ValidationAreaProposalTrigger, MatchLifecycleTrigger) note them while the change is
 * made. Temporal out of reach then fails no request, as the change is already written:
 * it is logged, and the trigger's next signal-with-start starts the workflow missing.
 */
#[AsDoctrineListener(event: Events::postFlush)]
final class CommittedTemporalCalls implements ResetInterface
{
    /** @var array<string, \Closure(TemporalClient): void> the calls of the flush in progress, by workflow id and kind */
    private array $calls = [];

    public function __construct(
        private readonly TemporalClient $temporal,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function start(string $type, string $workflowId, string ...$ids): void
    {
        $this->calls['start '.$workflowId] = static fn (TemporalClient $temporal) => $temporal->start($type, $workflowId, ...$ids);
    }

    public function signalWithStart(string $type, string $workflowId, string $signal, string ...$ids): void
    {
        $this->calls[$signal.' '.$workflowId] = static fn (TemporalClient $temporal) => $temporal->signalWithStart($type, $workflowId, $signal, ...$ids);
    }

    public function postFlush(): void
    {
        $calls = $this->calls;
        $this->reset();

        foreach ($calls as $call => $send) {
            try {
                $send($this->temporal);
            } catch (TemporalUnavailable $exception) {
                $this->logger->error('Temporal did not take "{call}": {message}', [
                    'call' => $call,
                    'message' => $exception->getMessage(),
                    'exception' => $exception,
                ]);
            }
        }
    }

    public function reset(): void
    {
        $this->calls = [];
    }
}
