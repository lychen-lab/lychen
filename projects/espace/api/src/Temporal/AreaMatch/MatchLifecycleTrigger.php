<?php

declare(strict_types=1);

namespace App\Temporal\AreaMatch;

use App\Entity\AreaMatch;
use App\Temporal\CommittedTemporalCalls;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

/**
 * Hands a contact's lifecycle to Temporal: its request starts MatchLifecycleWorkflow,
 * the owner's answer (or the requester's withdrawal before it) signals it, starting it
 * first if its start was lost. Sent once the change is committed (CommittedTemporalCalls).
 */
#[AsEntityListener(event: Events::postPersist, method: 'onRequested', entity: AreaMatch::class)]
final readonly class MatchLifecycleTrigger
{
    public function __construct(private CommittedTemporalCalls $temporal)
    {
    }

    public function onRequested(AreaMatch $match): void
    {
        $matchId = (string) $match->getUuid();
        $this->temporal->start(MatchLifecycleWorkflow::TYPE, MatchLifecycleWorkflow::workflowId($matchId), $matchId);
    }

    #[AsCompletedListener(workflow: AreaMatchWorkflow::NAME)]
    public function onCompleted(CompletedEvent $event): void
    {
        $match = $event->getSubject();
        $transition = $event->getTransition()?->getName();
        if (!$match instanceof AreaMatch) {
            return;
        }

        // A withdrawal after the answer concerns a lifecycle that has already ended.
        $answer = \in_array($transition, [AreaMatchWorkflow::TRANSITION_ACCEPT, AreaMatchWorkflow::TRANSITION_DECLINE], true)
            || (AreaMatchWorkflow::TRANSITION_CANCEL === $transition && null === $match->getAnsweredAt());
        if ($answer) {
            $matchId = (string) $match->getUuid();
            $this->temporal->signalWithStart(MatchLifecycleWorkflow::TYPE, MatchLifecycleWorkflow::workflowId($matchId), MatchLifecycleWorkflow::SIGNAL_ANSWERED, $matchId);
        }
    }
}
