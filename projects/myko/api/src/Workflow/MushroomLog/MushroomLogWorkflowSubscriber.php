<?php

namespace App\Workflow\MushroomLog;

use App\Entity\JournalEntry;
use App\Entity\MushroomLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Workflow\Attribute\AsTransitionListener;
use Symfony\Component\Workflow\Event\Event;

/**
 * What the transitions of MushroomLogWorkflow do besides changing the log's state.
 *
 * The entry is only persisted here: whoever applies the transition flushes it with the new
 * state (WorkflowTransitionProcessor, in its transaction, for the exposed transitions).
 */
final readonly class MushroomLogWorkflowSubscriber
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * Records every transition in the log's journal, as a `state_change` entry "from → to".
     * A state machine has one transition per origin state, so each has a single from and to.
     *
     * @param Event<object> $event
     */
    #[AsTransitionListener(workflow: MushroomLogWorkflow::NAME)]
    public function onTransition(Event $event): void
    {
        $log = $event->getSubject();
        \assert($log instanceof MushroomLog);
        $transition = $event->getTransition();

        $entry = (new JournalEntry())
            ->setMushroomLog($log)
            ->setOccurredAt(new \DateTimeImmutable())
            ->setKind(JournalEntry::STATE_CHANGE)
            ->setText(\sprintf('%s → %s', $transition->getFroms()[0], $transition->getTos()[0]));

        $this->entityManager->persist($entry);
    }
}
