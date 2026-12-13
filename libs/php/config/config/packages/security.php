<?php

declare(strict_types=1);

use Lychen\UtilZitadelBundle\Authenticator\ZitadelUserAuthenticator;
use Lychen\UtilZitadelBundle\UserProvider\ZitadelUserProvider;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

// No access_control here: SecurityBundle only accepts it from a single config, so each
// API declares its own rules. No firewall can be added after these either: an API adds
// its authenticators to `main`, a list appended after Zitadel's. Its own user providers
// cannot go in `all_users`: they would follow Zitadel's, which fails on any identifier
// that is not a Zitadel access token. An API with providers declares its own chain,
// Zitadel's last, and sets it as `main`'s provider (README, "What stays in the API").
return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->extension('security', [
        'access_decision_manager' => [
            'allow_if_all_abstain' => false,
            'strategy' => 'unanimous',
        ],
        'firewalls' => [
            'dev' => [
                'pattern' => '^/(_(profiler|wdt)|css|images|js)/',
                'security' => false,
            ],
            'main' => [
                'custom_authenticators' => [
                    ZitadelUserAuthenticator::class,
                ],
                'lazy' => true,
                'pattern' => '^/',
                'provider' => 'all_users',
                'stateless' => true,
            ],
        ],
        'providers' => [
            'all_users' => [
                'chain' => [
                    'providers' => [
                        'zitadel_user_provider',
                    ],
                ],
            ],
            'zitadel_user_provider' => [
                'id' => ZitadelUserProvider::class,
            ],
        ],
    ]);
    if ('test' === $containerConfigurator->env()) {
        $containerConfigurator->services()
            ->alias('security', Security::class)
            ->public();
    }
};
