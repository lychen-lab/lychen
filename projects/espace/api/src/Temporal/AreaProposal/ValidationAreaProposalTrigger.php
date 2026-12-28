<?php

declare(strict_types=1);

namespace App\Temporal\AreaProposal;

use App\Entity\AreaProposal;
use App\Temporal\TemporalClient;
use App\Temporal\TemporalUnavailable;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;
use Psr\Log\LoggerInterface;
use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Hands a proposal's validation to Temporal: its owner's `submit` starts
 * ValidationAreaProposalWorkflow, moderation's `publish` or `reject` signals it
 * (starting it first if its start was lost). Whoever applies the transition: the API's
 * operations, or any other code going through the Symfony workflow.
 *
 * Only once the change is committed, so that the activities read it: a transition is
 * noted when applied, sent after the flush. Temporal being unreachable then fails no
 * request, which has already been written: it is logged, and the next decision's
 * signal starts the workflow that is missing.
 */
#[AsDoctrineListener(event: Events::postFlush)]
final class ValidationAreaProposalTrigger implements ResetInterface
{
    /** @var array<string, bool> the proposals transitioned in the flush in progress: whether moderation decided, by UUID */
    private array $transitioned = [];

    public function __construct(
        private readonly TemporalClient $temporal,
        private readonly LoggerInterface $logger,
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

        if (AreaProposalWorkflow::TRANSITION_SUBMIT === $transition) {
            $this->transitioned[(string) $proposal->getUuid()] = false;
        } elseif (\in_array($transition, AreaProposalWorkflow::MODERATION_TRANSITIONS, true)) {
            $this->transitioned[(string) $proposal->getUuid()] = true;
        }
    }

    public function postFlush(): void
    {
        $transitioned = $this->transitioned;
        $this->reset();

        foreach ($transitioned as $proposalId => $decided) {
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

    public function reset(): void
    {
        $this->transitioned = [];
    }
}
