<?php

declare(strict_types=1);

namespace App\Temporal\AreaProposal;

use App\Entity\AreaProposal;
use App\Temporal\CommittedTemporalCalls;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

/**
 * Hands a proposal's validation to Temporal: its owner's `submit` starts
 * ValidationAreaProposalWorkflow, moderation's `publish` or `reject` signals it
 * (starting it first if its start was lost). Whoever applies the transition: the API's
 * operations, or any other code going through the Symfony workflow. Sent once the change
 * is committed (CommittedTemporalCalls).
 */
final readonly class ValidationAreaProposalTrigger
{
    public function __construct(private CommittedTemporalCalls $temporal)
    {
    }

    #[AsCompletedListener(workflow: AreaProposalWorkflow::NAME)]
    public function onCompleted(CompletedEvent $event): void
    {
        $proposal = $event->getSubject();
        $transition = $event->getTransition()?->getName();
        if (!$proposal instanceof AreaProposal) {
            return;
        }

        $proposalId = (string) $proposal->getUuid();
        $workflowId = ValidationAreaProposalWorkflow::workflowId($proposalId);
        if (AreaProposalWorkflow::TRANSITION_SUBMIT === $transition) {
            $this->temporal->start(ValidationAreaProposalWorkflow::TYPE, $workflowId, $proposalId);
        } elseif (\in_array($transition, AreaProposalWorkflow::MODERATION_TRANSITIONS, true)) {
            $this->temporal->signalWithStart(ValidationAreaProposalWorkflow::TYPE, $workflowId, ValidationAreaProposalWorkflow::SIGNAL_DECIDED, $proposalId);
        }
    }
}
