<?php

namespace Lychen\Api\Doctrine;

/**
 * What a change of the database hands to someone else (a workflow engine, say), who may read it
 * at once and so must not hear of it before it is committed.
 *
 * Doctrine's postFlush is no such moment: it follows the flush's own commit, which only releases
 * a savepoint when the flush runs in a wider transaction, as WorkflowTransitionProcessor's.
 */
final class AfterCommit
{
    /** @var array<string, \Closure(): void> */
    private array $calls = [];

    /**
     * Runs $call once the transaction in progress, or else the next one, is committed, however
     * many transactions are nested in it, and never if it is rolled back. A later call of the
     * same $key takes the place of an earlier one.
     *
     * The change is already written when $call runs: it must handle its own failures. It must not
     * use the database either, as the connection is still ending its transaction.
     *
     * @param \Closure(): void $call
     */
    public function run(string $key, \Closure $call): void
    {
        $this->calls[$key] = $call;
    }

    /** @internal AfterCommitMiddleware calls it. */
    public function committed(): void
    {
        $calls = $this->calls;
        $this->reset();

        foreach ($calls as $call) {
            $call();
        }
    }

    /** Forgets the calls: their transaction was rolled back, or never came (`kernel.reset`). */
    public function reset(): void
    {
        $this->calls = [];
    }
}
