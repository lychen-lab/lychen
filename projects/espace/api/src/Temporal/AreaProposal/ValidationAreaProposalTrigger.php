<?php

declare(strict_types=1);

namespace App\Temporal\AreaProposal;

use App\Entity\AreaProposal;
use App\Temporal\TemporalClient;
use App\Temporal\TemporalUnavailable;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Api\Doctrine\AfterCommit;
use Psr\Log\LoggerInterface;
use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

/**
 * Hands a proposal's validation to Temporal: its owner's `submit` starts
 * ValidationAreaProposalWorkflow, moderation's `publish` or `reject` signals it
 * (starting it first if its start was lost). Whoever applies the transition: the API's
 * operations, or any other code going through the Symfony workflow.
 *
 * Only once the change is committed (AfterCommit), so that the activities read it.
 * Temporal being unreachable then fails no request, which has already been written: it is
 * logged, and the next decision's signal starts the workflow that is missing.
 */
final readonly class ValidationAreaProposalTrigger
{
    public function __construct(
        private TemporalClient $temporal,
        private LoggerInterface $logger,
        private AfterCommit $afterCommit,
    ) {
    }

    #[AsCompletedListener(workflow: AreaProposalWorkflow::NAME)]
    public function onCompleted(CompletedEvent $event): void
    {
        $proposal = $event->getSubject();
        $transition = $event->getTransition()?->getName();
        if (!$proposal instanceof AreaProposal) {
            return;
        }

        $decided = \in_array($transition, AreaProposalWorkflow::MODERATION_TRANSITIONS, true);
        if ($decided || AreaProposalWorkflow::TRANSITION_SUBMIT === $transition) {
            $proposalId = (string) $proposal->getUuid();
            $this->afterCommit->run(ValidationAreaProposalWorkflow::workflowId($proposalId), fn () => $this->send($proposalId, $decided));
        }
    }

    private function send(string $proposalId, bool $decided): void
    {
        $workflowId = ValidationAreaProposalWorkflow::workflowId($proposalId);
        try {
            if ($decided) {
                $this->temporal->signalWithStart(ValidationAreaProposalWorkflow::TYPE, $workflowId, ValidationAreaProposalWorkflow::SIGNAL_DECIDED, $proposalId);
            } else {
                $this->temporal->start(ValidationAreaProposalWorkflow::TYPE, $workflowId, $proposalId);
            }
        } catch (TemporalUnavailable $exception) {
            $this->logger->error('The validation workflow of area proposal {proposal} was not {action}: {message}', [
                'proposal' => $proposalId,
                'action' => $decided ? 'signalled' : 'started',
                'message' => $exception->getMessage(),
                'exception' => $exception,
            ]);
        }
    }
}
