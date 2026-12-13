<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/doctrine.php');

    $containerConfigurator->extension('doctrine', [
        'orm' => [
            'entity_managers' => [
                'default' => [
                    'mappings' => [
                        // lychen/event-bus's outbox_event and processed_event tables.
                        'LychenEventBus' => [
                            'alias' => 'LychenEventBus',
                            'dir' => '%kernel.project_dir%/vendor/lychen/event-bus/src/Entity',
                            'is_bundle' => false,
                            'prefix' => 'Lychen\EventBus\Entity',
                            'type' => 'attribute',
                        ],
                    ],
                ],
            ],
        ],
    ]);
};
