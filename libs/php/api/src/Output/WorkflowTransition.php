<?php

namespace Lychen\Api\Output;

/**
 * A transition of a workflow (see WorkflowDefinition).
 */
final readonly class WorkflowTransition
{
    public function __construct(
        /** Name of the transition, e.g. `reserve`. */
        public string $name,
        /**
         * The places it leaves, all at once: a single one for a state machine, where a
         * transition that can leave several places is listed once per place.
         *
         * @var list<string>
         */
        public array $from,
        /**
         * The places it leads to: a single one for a state machine.
         *
         * @var list<string>
         */
        public array $to,
    ) {
    }
}
