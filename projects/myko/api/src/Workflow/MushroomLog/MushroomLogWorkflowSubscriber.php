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
     * Runs before the marking changes: the log's state is still the one it leaves.
     *
     * @param Event<object> $event
     */
    #[AsTransitionListener(workflow: MushroomLogWorkflow::NAME)]
    public function onTransition(Event $event): void
    {
        $log = $this->mushroomLog($event);

        $entry = (new JournalEntry())
            ->setMushroomLog($log)
            ->setOccurredAt(new \DateTimeImmutable())
            ->setKind(JournalEntry::STATE_CHANGE)
            ->setText(\sprintf('%s → %s', $log->getState(), $event->getTransition()->getTos()[0]));

        $this->entityManager->persist($entry);
    }

    /**
     * @param Event<object> $event
     */
    private function mushroomLog(Event $event): MushroomLog
    {
        $subject = $event->getSubject();

        return $subject instanceof MushroomLog
            ? $subject
            : throw new \LogicException(\sprintf('The "%s" workflow only supports %s, got %s.', MushroomLogWorkflow::NAME, MushroomLog::class, get_debug_type($subject)));
    }
}
