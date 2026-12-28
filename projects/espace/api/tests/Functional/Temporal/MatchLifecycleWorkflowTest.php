<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Temporal\AreaMatch\MatchLifecycleWorkflow;
use App\Tests\Utils\Temporal\WorkflowTestCase;
use Symfony\Component\Uid\Uuid;
use Temporal\Client\WorkflowOptions;
use Temporal\Workflow\WorkflowRunInterface;

/**
 * MatchLifecycleWorkflow's orchestration, its activities mocked (tested on their own by
 * MatchLifecycleActivitiesTest). The 14 days of the deadline are skipped.
 */
final class MatchLifecycleWorkflowTest extends WorkflowTestCase
{
    public function testTheRequesterIsToldOfTheAcceptance(): void
    {
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyOwner', true);
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyRequesterOfAcceptance', true);
        $matchId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(MatchLifecycleWorkflow::class, $this->options($matchId));
        $run = $this->workflowClient->start($workflow, $matchId);

        $workflow->answered();

        self::assertSame(MatchLifecycleWorkflow::OUTCOME_ACCEPTED, $run->getResult('string'));
    }

    public function testARefusalOrAWithdrawalEndsItSilently(): void
    {
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyOwner', true);
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyRequesterOfAcceptance', false);
        $matchId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(MatchLifecycleWorkflow::class, $this->options($matchId));
        $run = $this->workflowClient->start($workflow, $matchId);

        $workflow->answered();

        self::assertSame(MatchLifecycleWorkflow::OUTCOME_ENDED, $run->getResult('string'));
    }

    public function testAnUnansweredRequestExpiresAtItsDeadline(): void
    {
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyOwner', true);
        $this->activityMocks->expectCompletion('MatchLifecycle.expire', true);

        self::assertSame(MatchLifecycleWorkflow::OUTCOME_EXPIRED, $this->start()->getResult('string'));
    }

    /** Novu may refuse it for days: a template missing, a key not set. */
    public function testANotificationThatFailsHoldsNothingBack(): void
    {
        $this->activityMocks->expectFailure('MatchLifecycle.notifyOwner', new \RuntimeException('Novu answered 503.'));
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyRequesterOfAcceptance', true);
        $matchId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(MatchLifecycleWorkflow::class, $this->options($matchId));
        $run = $this->workflowClient->start($workflow, $matchId);

        $workflow->answered();

        // The deadline is not worth skipping: 14 days of retries take the test server half a minute.
        self::assertSame(MatchLifecycleWorkflow::OUTCOME_ACCEPTED, $run->getResult('string', 10));
    }

    public function testAnAnswerWhoseSignalWasLostIsToldAtTheDeadline(): void
    {
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyOwner', true);
        $this->activityMocks->expectCompletion('MatchLifecycle.expire', false);
        $this->activityMocks->expectCompletion('MatchLifecycle.notifyRequesterOfAcceptance', true);

        self::assertSame(MatchLifecycleWorkflow::OUTCOME_ACCEPTED, $this->start()->getResult('string'));
    }

    /** @return WorkflowRunInterface<string> */
    private function start(): WorkflowRunInterface
    {
        $matchId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(MatchLifecycleWorkflow::class, $this->options($matchId));

        return $this->workflowClient->start($workflow, $matchId);
    }

    /** The options the API starts it with: espace's queue, the contact's workflow id. */
    private function options(string $matchId): WorkflowOptions
    {
        return $this->workflowOptions()->withWorkflowId(MatchLifecycleWorkflow::workflowId($matchId));
    }
}
