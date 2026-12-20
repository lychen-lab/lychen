<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal;

use App\Tests\Functional\Temporal\Fixture\GreetingWorkflow;
use App\Tests\Utils\Temporal\WorkflowTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * The Temporal Test Framework as the workflow tests use it: the worker of the test
 * environment runs a workflow and its activities (services of the container), takes
 * its signals, skips its timers, and serves an activity's mocked result.
 */
final class TemporalHarnessTest extends WorkflowTestCase
{
    public function testTheWorkerRunsAWorkflowAndTakesItsSignals(): void
    {
        $id = (string) Uuid::v7();
        $workflow = $this->workflowClient->newWorkflowStub(GreetingWorkflow::class, $this->workflowOptions());
        $run = $this->workflowClient->start($workflow, $id);

        $workflow->answer('welcome');

        self::assertSame(\sprintf('Hello %s from the test worker, welcome', $id), $run->getResult('string'));
    }

    public function testTimeSkipsAheadWhileAWorkflowWaits(): void
    {
        $workflow = $this->workflowClient->newWorkflowStub(GreetingWorkflow::class, $this->workflowOptions());
        $startedAt = microtime(true);
        $run = $this->workflowClient->start($workflow, 'nobody');

        self::assertSame('Hello nobody from the test worker, unanswered', $run->getResult('string'));
        self::assertLessThan(30, microtime(true) - $startedAt, 'The 14 days of the wait are skipped.');
    }

    public function testAnActivityCanBeMocked(): void
    {
        $this->activityMocks->expectCompletion('Fixture.greet', 'Mocked');
        $workflow = $this->workflowClient->newWorkflowStub(GreetingWorkflow::class, $this->workflowOptions());
        $run = $this->workflowClient->start($workflow, 'nobody');

        self::assertSame('Mocked, unanswered', $run->getResult('string'));
    }
}
