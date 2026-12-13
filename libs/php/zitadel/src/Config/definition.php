<?php

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;

return static function (DefinitionConfigurator $definition): void {
    $definition->rootNode()
        ->children()
        ->arrayNode('user')
        ->addDefaultsIfNotSet()
        ->children()
        ->scalarNode('class')
        ->defaultNull()
        ->info('The API\'s user entity, an AbstractZitadelUser, created from Zitadel\'s userinfo. Without one, the API keeps no user: ZitadelUserProvider gives a ZitadelUser, never stored.')
        ->end()
        ->end()
        ->end() // user
        ->end();
};
