<?php

namespace App\Workflow\AreaMatch;

use App\Entity\AreaMatch;
use App\Workflow\AreaLifecycle;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Component\Workflow\Event\GuardEvent;
use Symfony\Component\Workflow\TransitionBlocker;

/**
 * The rules of a contact's lifecycle, bound to its workflow so that they hold whoever applies a
 * transition: the API today, the Temporal activities of the MatchLifecycleWorkflow later.
 *
 * - Only a request still in time is answered: past its deadline it only expires.
 * - An answer dates the contact (answeredAt), an end too (endedAt), and each is its latest
 *   activity.
 * - The agreement closes the requester's request it answers, if it is still open.
 */
final readonly class AreaMatchLifecycleSubscriber implements EventSubscriberInterface
{
    public const string TOO_LATE = '5b6f1f8e-2a4c-4d1e-9c7b-3e2f1a0d9c84';

    private const array ANSWERS = [AreaMatchWorkflow::TRANSITION_ACCEPT, AreaMatchWorkflow::TRANSITION_DECLINE];
    private const array ENDS = [
        AreaMatchWorkflow::TRANSITION_DECLINE,
        AreaMatchWorkflow::TRANSITION_CANCEL,
        AreaMatchWorkflow::TRANSITION_AGREE,
        AreaMatchWorkflow::TRANSITION_EXPIRE,
    ];

    public function __construct(
        private ClockInterface $clock,
        private AreaLifecycle $areaLifecycle,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        $events = [];
        foreach (self::ANSWERS as $transition) {
            $events[\sprintf('workflow.%s.guard.%s', AreaMatchWorkflow::NAME, $transition)] = 'requireInTime';
        }
        $events[\sprintf('workflow.%s.completed', AreaMatchWorkflow::NAME)] = 'date';
        $events[\sprintf('workflow.%s.completed.%s', AreaMatchWorkflow::NAME, AreaMatchWorkflow::TRANSITION_AGREE)] = 'closeRequest';

        return $events;
    }

    /**
     * @param GuardEvent<object> $event
     */
    public function requireInTime(GuardEvent $event): void
    {
        $match = $event->getSubject();
        if ($match instanceof AreaMatch && $match->getRespondBy() <= $this->clock->now()) {
            $event->addTransitionBlocker(new TransitionBlocker('The request is past its deadline.', self::TOO_LATE));
        }
    }

    /**
     * @param CompletedEvent<object> $event
     */
    public function date(CompletedEvent $event): void
    {
        $match = $event->getSubject();
        $transition = $event->getTransition()?->getName();
        if (!$match instanceof AreaMatch) {
            return;
        }

        $now = $this->clock->now();
        $match->setLastActivityAt($now);
        if (\in_array($transition, self::ANSWERS, true)) {
            $match->setAnsweredAt($now);
        }
        if (\in_array($transition, self::ENDS, true)) {
            $match->setEndedAt($now);
        }
    }

    /**
     * @param CompletedEvent<object> $event
     */
    public function closeRequest(CompletedEvent $event): void
    {
        $request = ($match = $event->getSubject()) instanceof AreaMatch ? $match->getRequest() : null;
        if (null !== $request && \in_array($request->getPlace(), [\App\Workflow\AreaRequest\AreaRequestWorkflow::PLACE_ACTIVE, \App\Workflow\AreaRequest\AreaRequestWorkflow::PLACE_PENDING_VALIDATION], true)) {
            $this->areaLifecycle->archive($request);
        }
    }
}
