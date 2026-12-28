<?php

declare(strict_types=1);

use App\Entity\AreaMatch;
use App\Entity\AreaProposal;
use App\Entity\AreaRequest;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->extension('framework', [
        'workflows' => [
            AreaMatchWorkflow::NAME => [
                'audit_trail' => [
                    'enabled' => true,
                ],
                'initial_marking' => AreaMatchWorkflow::PLACE_REQUESTED,
                'marking_store' => [
                    'property' => 'place',
                    'type' => 'method',
                ],
                'places' => AreaMatchWorkflow::PLACES,
                'supports' => [
                    AreaMatch::class,
                ],
                'transitions' => [
                    AreaMatchWorkflow::TRANSITION_ACCEPT => [
                        'from' => AreaMatchWorkflow::PLACE_REQUESTED,
                        'to' => AreaMatchWorkflow::PLACE_ACCEPTED,
                    ],
                    AreaMatchWorkflow::TRANSITION_DECLINE => [
                        'from' => AreaMatchWorkflow::PLACE_REQUESTED,
                        'to' => AreaMatchWorkflow::PLACE_DECLINED,
                    ],
                    AreaMatchWorkflow::TRANSITION_CANCEL => [
                        'from' => AreaMatchWorkflow::ACTIVE_PLACES,
                        'to' => AreaMatchWorkflow::PLACE_CANCELLED,
                    ],
                    AreaMatchWorkflow::TRANSITION_AGREE => [
                        'from' => AreaMatchWorkflow::PLACE_ACCEPTED,
                        'to' => AreaMatchWorkflow::PLACE_AGREED,
                    ],
                    AreaMatchWorkflow::TRANSITION_EXPIRE => [
                        'from' => AreaMatchWorkflow::PLACE_REQUESTED,
                        'to' => AreaMatchWorkflow::PLACE_EXPIRED,
                    ],
                ],
                'type' => 'state_machine',
            ],
            AreaRequestWorkflow::NAME => [
                'audit_trail' => [
                    'enabled' => true,
                ],
                'initial_marking' => AreaRequestWorkflow::PLACE_DRAFT,
                'marking_store' => [
                    'property' => 'place',
                    'type' => 'method',
                ],
                'places' => AreaRequestWorkflow::PLACES,
                'supports' => [
                    AreaRequest::class,
                ],
                'transitions' => [
                    AreaRequestWorkflow::TRANSITION_ARCHIVE => [
                        'from' => [
                            AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
                            AreaRequestWorkflow::PLACE_ACTIVE,
                        ],
                        'to' => AreaRequestWorkflow::PLACE_ARCHIVED,
                    ],
                    AreaRequestWorkflow::TRANSITION_APPROVE => [
                        'from' => AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
                        'to' => AreaRequestWorkflow::PLACE_ACTIVE,
                    ],
                    // Back to draft, like a proposal: the requester fixes it and submits again.
                    AreaRequestWorkflow::TRANSITION_REJECT => [
                        'from' => AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
                        'to' => AreaRequestWorkflow::PLACE_DRAFT,
                    ],
                    AreaRequestWorkflow::TRANSITION_SUBMIT => [
                        'from' => AreaRequestWorkflow::PLACE_DRAFT,
                        'to' => AreaRequestWorkflow::PLACE_PENDING_VALIDATION,
                    ],
                ],
                'type' => 'state_machine',
            ],
            AreaProposalWorkflow::NAME => [
                'audit_trail' => [
                    'enabled' => true,
                ],
                'initial_marking' => AreaProposalWorkflow::PLACE_DRAFT,
                'marking_store' => [
                    'property' => 'place',
                    'type' => 'method',
                ],
                'places' => AreaProposalWorkflow::PLACES,
                'supports' => [
                    AreaProposal::class,
                ],
                'transitions' => [
                    AreaProposalWorkflow::TRANSITION_ARCHIVE => [
                        'from' => [
                            AreaProposalWorkflow::PLACE_VERIFICATION,
                            AreaProposalWorkflow::PLACE_PUBLISHED,
                        ],
                        'to' => AreaProposalWorkflow::PLACE_ARCHIVED,
                    ],
                    AreaProposalWorkflow::TRANSITION_PUBLISH => [
                        'from' => AreaProposalWorkflow::PLACE_VERIFICATION,
                        'to' => AreaProposalWorkflow::PLACE_PUBLISHED,
                    ],
                    AreaProposalWorkflow::TRANSITION_REJECT => [
                        'from' => AreaProposalWorkflow::PLACE_VERIFICATION,
                        'to' => AreaProposalWorkflow::PLACE_DRAFT,
                    ],
                    AreaProposalWorkflow::TRANSITION_SUBMIT => [
                        'from' => AreaProposalWorkflow::PLACE_DRAFT,
                        'to' => AreaProposalWorkflow::PLACE_VERIFICATION,
                    ],
                ],
                'type' => 'state_machine',
            ],
        ],
    ]);
};
