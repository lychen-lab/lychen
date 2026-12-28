<?php

declare(strict_types=1);

namespace App\Tests\Utils\Temporal;

use Temporal\Client\WorkflowOptions;
use Temporal\Testing\TimeSkippingWorkflowTestCase;

/**
 * A test of espace's workflows, with the Temporal Test Framework
 * (docs/espace/architecture.md): they run on the worker of the test environment,
 * time skips ahead whenever they wait ($this->workflowClient's getResult()), and
 * $this->activityMocks gives an activity's result in place of the activity. An
 * activity that touches PostgreSQL is mocked there, and tested on its own as a
 * service: the worker is another process, out of the tests' transaction.
 */
abstract class WorkflowTestCase extends TimeSkippingWorkflowTestCase
{
    protected function setUp(): void
    {
        TemporalTestEnvironment::start();
        parent::setUp();
    }

    /** The options of a workflow started on espace's task queue, as the API starts them. */
    protected function workflowOptions(): WorkflowOptions
    {
        $taskQueue = $_SERVER['TEMPORAL_TASK_QUEUE'] ?? $_ENV['TEMPORAL_TASK_QUEUE'] ?? 'espace';
        \assert(\is_string($taskQueue));

        return WorkflowOptions::new()->withTaskQueue($taskQueue);
    }
}
