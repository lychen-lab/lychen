<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/messenger.php');

    if ('test' === $containerConfigurator->env()) {
        // The options opt into what zenstruck/messenger-test 2.0 makes the default: a
        // DelayStamp is honoured, and the transport's own checks leave PHPUnit's assertion
        // count alone.
        $testTransport = 'test://?support_delay_stamp=true&impacts_assertions_count=false';
        $containerConfigurator->extension('framework', [
            'messenger' => [
                'transports' => [
                    'async' => $testTransport,
                    'failed' => $testTransport,
                    'sync' => $testTransport,
                ],
            ],
        ]);
    } else {
        // The queue receives funga's own background work and the events of the other
        // services it subscribes to (projects/common/rabbitmq/subscriptions.conf);
        // lychen:event-bus:relay publishes funga's events under their own type through this
        // same transport (lychen/event-bus).
        $containerConfigurator->extension('framework', [
            'messenger' => [
                'transports' => [
                    'async' => [
                        'options' => [
                            // Wait up to 5 s for the broker to confirm each message it is
                            // given: the outbox relay marks an event published only once the
                            // broker has it, and a retry is only dropped from the queue once
                            // re-published.
                            'confirm_timeout' => 5,
                        ],
                        // Retried after 2 s, 10 s then 60 s (lychen_event_bus.retry_delays),
                        // then sent to the failure transport.
                        'retry_strategy' => [
                            'service' => 'lychen_event_bus.retry_strategy',
                        ],
                    ],
                ],
            ],
        ]);
    }

    $containerConfigurator->extension('framework', [
        'messenger' => [
            'buses' => [
                'messenger.bus.default' => [
                    // A message from another service must be one of its events, typed
                    // after its routing key (lychen/event-bus's guard). Then a message is
                    // handled in one transaction, on a connection checked first (the
                    // worker's may have gone idle), committed before the worker
                    // acknowledges it. An event shares that transaction with its inbox
                    // record (InboxMiddleware), which skips an event already handled,
                    // and with the events its handlers record in the outbox.
                    'middleware' => [
                        'lychen_event_bus.middleware.guard',
                        'doctrine_ping_connection',
                        'doctrine_transaction',
                        'lychen_event_bus.middleware.inbox',
                    ],
                ],
            ],
            'default_bus' => 'messenger.bus.default',
            'serializer' => [
                // JSON, with the `type` header naming the message: the events are read
                // by services that share no PHP code with this one, each mapping the
                // type back to its own class (#[AsMessage(serializedTypeName: ...)]).
                'default_serializer' => 'lychen_event_bus.serializer',
                'symfony_serializer' => [
                    'format' => 'json',
                    'context' => [],
                ],
            ],
        ],
    ]);
};
