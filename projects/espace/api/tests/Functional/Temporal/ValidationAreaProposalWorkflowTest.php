<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Temporal\AreaProposal\ValidationAreaProposalWorkflow;
use App\Tests\Utils\Temporal\WorkflowTestCase;
use Symfony\Component\Uid\Uuid;
use Temporal\Client\WorkflowOptions;
use Temporal\Workflow\WorkflowRunInterface;

/**
 * ValidationAreaProposalWorkflow's orchestration, its activities mocked (tested on their
 * own by ValidationAreaProposalActivitiesTest).
 */
final class ValidationAreaProposalWorkflowTest extends WorkflowTestCase
{
    public function testModerationsDecisionIsToldToTheOwner(): void
    {
        $this->activityMocks->expectCompletion('ValidationAreaProposal.check', true);
        $this->activityMocks->expectCompletion('ValidationAreaProposal.notifyOwner', true);
        $proposalId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(ValidationAreaProposalWorkflow::class, $this->options($proposalId));
        $run = $this->workflowClient->start($workflow, $proposalId);

        $workflow->decided();

        self::assertSame(ValidationAreaProposalWorkflow::OUTCOME_NOTIFIED, $run->getResult('string'));
    }

    public function testADecisionBeforeTheCheckIsToldToo(): void
    {
        // The check finds the proposal published or sent back already: no wait.
        $this->activityMocks->expectCompletion('ValidationAreaProposal.check', false);
        $this->activityMocks->expectCompletion('ValidationAreaProposal.notifyOwner', true);
        $run = $this->start();

        self::assertSame(ValidationAreaProposalWorkflow::OUTCOME_NOTIFIED, $run->getResult('string'));
    }

    public function testAnArchivedProposalHasNothingToTell(): void
    {
        $this->activityMocks->expectCompletion('ValidationAreaProposal.check', false);
        $this->activityMocks->expectCompletion('ValidationAreaProposal.notifyOwner', false);
        $run = $this->start();

        self::assertSame(ValidationAreaProposalWorkflow::OUTCOME_NOTHING_TO_NOTIFY, $run->getResult('string'));
    }

    public function testTheWorkflowStopsWaitingForModerationAfterItsDelay(): void
    {
        $this->activityMocks->expectCompletion('ValidationAreaProposal.check', true);
        $run = $this->start();

        self::assertSame(ValidationAreaProposalWorkflow::OUTCOME_UNMODERATED, $run->getResult('string'));
    }

    /** @return WorkflowRunInterface<string> */
    private function start(): WorkflowRunInterface
    {
        $proposalId = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(ValidationAreaProposalWorkflow::class, $this->options($proposalId));

        return $this->workflowClient->start($workflow, $proposalId);
    }

    /** The options the API starts it with: espace's queue, the proposal's workflow id. */
    private function options(string $proposalId): WorkflowOptions
    {
        return $this->workflowOptions()->withWorkflowId(ValidationAreaProposalWorkflow::workflowId($proposalId));
    }
}
