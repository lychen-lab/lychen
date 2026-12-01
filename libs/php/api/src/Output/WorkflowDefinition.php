<?php

namespace Lychen\Api\Output;

use ApiPlatform\Metadata\ApiProperty;

/**
 * The places and transitions of a resource's workflow, the same for every item.
 */
final readonly class WorkflowDefinition
{
    public function __construct(
        /**
         * Every place of the workflow.
         *
         * @var list<string>
         */
        public array $places,
        /**
         * Every transition of the workflow.
         *
         * @var list<WorkflowTransition>
         */
        #[ApiProperty(genId: false)]
        public array $transitions,
    ) {
    }
}
