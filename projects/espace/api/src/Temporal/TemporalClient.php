<?php

declare(strict_types=1);

namespace App\Temporal;

/**
 * How the API starts and signals espace's workflows, on its task queue. Their
 * arguments are ids only (docs/espace/architecture.md, Temporal conventions): the
 * data stays in PostgreSQL, which the activities read.
 */
interface TemporalClient
{
    /**
     * Starts the workflow $type under the id $workflowId (which has no `/`), or does
     * nothing when a workflow of that id is already running: a retried start starts
     * nothing twice.
     *
     * @throws TemporalUnavailable
     */
    public function start(string $type, string $workflowId, string ...$ids): void;

    /**
     * Sends the signal $signal to the running workflow $workflowId.
     *
     * @throws WorkflowNotFound    when no workflow of that id is running
     * @throws TemporalUnavailable
     */
    public function signal(string $workflowId, string $signal, string ...$ids): void;

    /**
     * Sends the signal $signal, which takes no argument, to the workflow $workflowId,
     * starting it first as $type with the arguments $ids when none of that id is running:
     * the signal reaches a workflow whether or not its start went through.
     *
     * @throws TemporalUnavailable
     */
    public function signalWithStart(string $type, string $workflowId, string $signal, string ...$ids): void;
}
