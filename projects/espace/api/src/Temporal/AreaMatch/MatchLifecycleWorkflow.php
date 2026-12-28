<?php

declare(strict_types=1);

namespace App\Temporal\AreaMatch;

use App\Workflow\AreaMatch\AreaMatchLifecycle;
use Carbon\CarbonInterval;
use Temporal\Activity\ActivityOptions;
use Temporal\Workflow;
use Temporal\Workflow\SignalMethod;
use Temporal\Workflow\WorkflowInterface;
use Temporal\Workflow\WorkflowMethod;

/**
 * A contact's lifecycle (docs/espace/architecture.md): started when it is requested, it
 * tells the proposal's owner, gives them until the deadline to answer, then expires the
 * request or, if they accepted, tells the requester. A refusal or a withdrawal ends it
 * silently. The answers themselves are the parties' transitions, which the API applies
 * (MatchLifecycleTrigger), then signals here.
 */
#[WorkflowInterface]
final class MatchLifecycleWorkflow
{
    public const string TYPE = 'MatchLifecycleWorkflow';

    /** The owner answered, or the requester withdrew first. No argument: the activities read which. */
    public const string SIGNAL_ANSWERED = 'answered';

    /** The requester was told that the owner accepted. */
    public const string OUTCOME_ACCEPTED = 'accepted';

    /** Declined or withdrawn: nobody is told. */
    public const string OUTCOME_ENDED = 'ended';

    /** Unanswered past its deadline. */
    public const string OUTCOME_EXPIRED = 'expired';

    private bool $answered = false;

    public static function workflowId(string $matchId): string
    {
        return 'area-match-lifecycle-'.$matchId;
    }

    /** @return \Generator<mixed, mixed, mixed, string> one of the OUTCOME_ constants */
    #[WorkflowMethod(name: self::TYPE)]
    public function run(string $matchId): \Generator
    {
        $activities = Workflow::newActivityStub(
            MatchLifecycleActivities::class,
            ActivityOptions::new()->withStartToCloseTimeout(CarbonInterval::minute()),
        );
        // The same id for every attempt of one of this run's notifications, and only for it.
        $execution = Workflow::getInfo()->execution;
        $run = $execution->getID().'-'.$execution->getRunID();

        // Alongside the deadline, which a notification that keeps failing must not hold.
        Workflow::async(static function () use ($activities, $matchId, $run): \Generator {
            yield $activities->notifyOwner($matchId, $run.'-requested');
        });

        $answered = yield Workflow::awaitWithTimeout(
            CarbonInterval::days(AreaMatchLifecycle::RESPONSE_DAYS),
            fn (): bool => $this->answered,
        );
        // False if it was answered without a signal reaching here.
        if (!$answered) {
            $expired = yield $activities->expire($matchId);
            if ($expired) {
                return self::OUTCOME_EXPIRED;
            }
        }

        $told = yield $activities->notifyRequesterOfAcceptance($matchId, $run.'-accepted');

        return $told ? self::OUTCOME_ACCEPTED : self::OUTCOME_ENDED;
    }

    #[SignalMethod(name: self::SIGNAL_ANSWERED)]
    public function answered(): void
    {
        $this->answered = true;
    }
}
