<?php

declare(strict_types=1);

namespace App\Tests\Functional\Temporal\Fixture;

use Carbon\CarbonInterval;
use Temporal\Activity\ActivityOptions;
use Temporal\Workflow;
use Temporal\Workflow\SignalMethod;
use Temporal\Workflow\WorkflowInterface;
use Temporal\Workflow\WorkflowMethod;

/**
 * The workflow of the harness's own test (TemporalHarnessTest), registered in the test
 * environment only: it waits up to 14 days for an answer, as a moderation or a
 * contact would, then calls its activity.
 */
#[WorkflowInterface]
final class GreetingWorkflow
{
    private ?string $answer = null;

    /** @return \Generator<mixed, mixed, mixed, string> */
    #[WorkflowMethod(name: 'Fixture.Greeting')]
    public function greet(string $id): \Generator
    {
        $activities = Workflow::newActivityStub(
            GreetingActivities::class,
            ActivityOptions::new()->withStartToCloseTimeout(CarbonInterval::seconds(10)),
        );

        $answered = yield Workflow::awaitWithTimeout(CarbonInterval::days(14), fn (): bool => null !== $this->answer);
        $greeting = yield $activities->greet($id);

        return \sprintf('%s, %s', $greeting, $answered ? $this->answer : 'unanswered');
    }

    #[SignalMethod]
    public function answer(string $answer): void
    {
        $this->answer = $answer;
    }
}
