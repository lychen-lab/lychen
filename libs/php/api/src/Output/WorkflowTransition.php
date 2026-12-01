<?php

namespace Lychen\Api\Output;

/**
 * A transition of a workflow, given once whatever its places (see WorkflowDefinition).
 */
final readonly class WorkflowTransition
{
    public function __construct(
        /** Name of the transition, e.g. `reserve`. */
        public string $name,
        /**
         * Every place it leaves.
         *
         * @var list<string>
         */
        public array $from,
        /**
         * Every place it leads to.
         *
         * @var list<string>
         */
        public array $to,
    ) {
    }
}
