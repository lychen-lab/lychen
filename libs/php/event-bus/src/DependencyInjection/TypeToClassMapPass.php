<?php

namespace Lychen\EventBus\DependencyInjection;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Gives EventSerializer the map of serialized type names that Messenger builds for its Symfony
 * serializer from #[AsMessage(serializedTypeName: ...)] (MessengerPass, the serializer's fourth
 * argument), so that it tells a known event from an unknown one without Messenger's
 * getMessageType(), deprecated since Symfony 8.2.
 */
final class TypeToClassMapPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('lychen_event_bus.serializer') || !$container->hasDefinition('messenger.transport.symfony_serializer')) {
            return;
        }

        $arguments = $container->getDefinition('messenger.transport.symfony_serializer')->getArguments();
        $typeToClassMap = $arguments[3] ?? [];

        $container->getDefinition('lychen_event_bus.serializer')->setArgument(1, \is_array($typeToClassMap) ? $typeToClassMap : []);
    }
}
