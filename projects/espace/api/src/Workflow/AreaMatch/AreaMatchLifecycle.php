<?php

namespace App\Workflow\AreaMatch;

use App\Entity\AreaMatch;
use App\Entity\AreaProposal;
use App\Entity\AreaRequest;
use App\Entity\Person;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Workflow\Exception\NotEnabledTransitionException;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * The domain service of a contact, which the API and the Temporal activities of
 * MatchLifecycleWorkflow call as they are: every rule of the lifecycle is here or in
 * AreaMatchLifecycleSubscriber, bound to the workflow, never in a controller.
 */
final readonly class AreaMatchLifecycle
{
    /** How long the owner has to answer: MatchLifecycleWorkflow waits as long. */
    public const int RESPONSE_DAYS = 14;
    public const string RESPONSE_DELAY = '+'.self::RESPONSE_DAYS.' days';

    public function __construct(
        #[Target(AreaMatchWorkflow::NAME)]
        private WorkflowInterface $workflow,
        private ClockInterface $clock,
    ) {
    }

    /** A new contact, requested: its deadline runs from now. */
    public function request(AreaProposal $proposal, Person $requester, string $introduction, ?AreaRequest $request = null): AreaMatch
    {
        $now = $this->clock->now();

        return new AreaMatch()
            ->setProposal($proposal)
            ->setRequester($requester)
            ->setRequest($request)
            ->setIntroduction($introduction)
            ->setRespondBy($now->modify(self::RESPONSE_DELAY))
            ->setLastActivityAt($now);
    }

    /**
     * @throws NotEnabledTransitionException
     */
    public function apply(AreaMatch $match, string $transition): void
    {
        $this->workflow->apply($match, $transition);
    }

    /**
     * Expires the requests unanswered past their deadline: how many.
     *
     * @param iterable<AreaMatch> $unanswered
     */
    public function expire(iterable $unanswered): int
    {
        $expired = 0;
        foreach ($unanswered as $match) {
            if ($this->workflow->can($match, AreaMatchWorkflow::TRANSITION_EXPIRE)) {
                $this->workflow->apply($match, AreaMatchWorkflow::TRANSITION_EXPIRE);
                ++$expired;
            }
        }

        return $expired;
    }
}
