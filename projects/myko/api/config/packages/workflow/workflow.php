<?php

declare(strict_types=1);

use App\Entity\MushroomLog;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->extension('framework', [
        'workflows' => [
            MushroomLogWorkflow::NAME => [
                'initial_marking' => MushroomLogWorkflow::PLACE_PREPARED,
                'marking_store' => [
                    'property' => 'state',
                    'type' => 'method',
                ],
                'places' => MushroomLogWorkflow::PLACES,
                'supports' => [
                    MushroomLog::class,
                ],
                'transitions' => [
                    MushroomLogWorkflow::TRANSITION_INOCULATE => [
                        'from' => MushroomLogWorkflow::PLACE_PREPARED,
                        'to' => MushroomLogWorkflow::PLACE_INCUBATING,
                    ],
                    MushroomLogWorkflow::TRANSITION_CANCEL_INOCULATION => [
                        'from' => MushroomLogWorkflow::PLACE_INCUBATING,
                        'to' => MushroomLogWorkflow::PLACE_PREPARED,
                    ],
                    MushroomLogWorkflow::TRANSITION_START_FRUITING => [
                        'from' => MushroomLogWorkflow::PLACE_INCUBATING,
                        'to' => MushroomLogWorkflow::PLACE_FRUITING,
                    ],
                    MushroomLogWorkflow::TRANSITION_RETIRE => [
                        'from' => [
                            MushroomLogWorkflow::PLACE_PREPARED,
                            MushroomLogWorkflow::PLACE_INCUBATING,
                            MushroomLogWorkflow::PLACE_FRUITING,
                        ],
                        'to' => MushroomLogWorkflow::PLACE_RETIRED,
                    ],
                ],
                'type' => 'state_machine',
            ],
        ],
    ]);
};
