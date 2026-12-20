<?php

declare(strict_types=1);

namespace App\Temporal\AreaProposal;

use Carbon\CarbonInterval;
use Temporal\Activity\ActivityOptions;
use Temporal\Workflow;
use Temporal\Workflow\SignalMethod;
use Temporal\Workflow\WorkflowInterface;
use Temporal\Workflow\WorkflowMethod;

/**
 * The validation of a submitted area proposal (docs/espace/architecture.md): started by
 * its owner's `submit`, it checks the proposal, waits for moderation's decision, then
 * tells the owner. The decision itself is the moderator's `publish` or `reject`, which
 * the API applies (ValidationAreaProposalTrigger), then signals here.
 *
 * One run per submission, under workflowId(): a proposal sent back to its owner and
 * submitted again starts a new one.
 */
#[WorkflowInterface]
final class ValidationAreaProposalWorkflow
{
    public const string TYPE = 'ValidationAreaProposalWorkflow';

    /** Moderation published or rejected the proposal. No argument: the activities read which. */
    public const string SIGNAL_DECIDED = 'decided';

    /** How long the workflow waits for moderation: past it, it ends, and a later decision starts a new run. */
    public const int MODERATION_DAYS = 30;

    /** The owner was told of the decision. */
    public const string OUTCOME_NOTIFIED = 'notified';

    /** There was nothing to tell the owner: the proposal was archived or deleted meanwhile. */
    public const string OUTCOME_NOTHING_TO_NOTIFY = 'nothing_to_notify';

    /** Moderation did not decide in time. */
    public const string OUTCOME_UNMODERATED = 'unmoderated';

    private bool $decided = false;

    public static function workflowId(string $proposalId): string
    {
        return 'area-proposal-validation-'.$proposalId;
    }

    /** @return \Generator<mixed, mixed, mixed, string> one of the OUTCOME_ constants */
    #[WorkflowMethod(name: self::TYPE)]
    public function validate(string $proposalId): \Generator
    {
        $activities = Workflow::newActivityStub(
            ValidationAreaProposalActivities::class,
            ActivityOptions::new()->withStartToCloseTimeout(CarbonInterval::minute()),
        );

        // False when moderation decided before the check, or the owner archived it.
        $awaitsModeration = yield $activities->check($proposalId);
        if ($awaitsModeration) {
            $decided = yield Workflow::awaitWithTimeout(
                CarbonInterval::days(self::MODERATION_DAYS),
                fn (): bool => $this->decided,
            );
            if (!$decided) {
                return self::OUTCOME_UNMODERATED;
            }
        }

        // The same id for every attempt of this run's notification, and only for it.
        $execution = Workflow::getInfo()->execution;
        $notified = yield $activities->notifyOwner($proposalId, $execution->getID().'-'.$execution->getRunID());

        return $notified ? self::OUTCOME_NOTIFIED : self::OUTCOME_NOTHING_TO_NOTIFY;
    }

    #[SignalMethod(name: self::SIGNAL_DECIDED)]
    public function decided(): void
    {
        $this->decided = true;
    }
}
