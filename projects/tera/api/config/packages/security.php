<?php

declare(strict_types=1);

use App\Security\Authenticator\LandApiKeyAuthenticator;
use App\Security\Authenticator\PersonApiKeyAuthenticator;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/security.php');

    $containerConfigurator->extension('security', [
        'access_control' => [
            [
                'path' => '^/api/docs',
                'roles' => 'PUBLIC_ACCESS',
            ],
            [
                'path' => '^/api/',
                'roles' => 'IS_AUTHENTICATED_FULLY',
            ],
        ],
        'firewalls' => [
            'main' => [
                'custom_authenticators' => [
                    PersonApiKeyAuthenticator::class,
                    LandApiKeyAuthenticator::class,
                ],
                // The API keys' providers must be asked before Zitadel's, which sends
                // any identifier to Zitadel's userinfo as an access token: on an API
                // key's jti that fails with an HTTP error, not a UserNotFoundException,
                // so the chain would stop there. The shared `all_users` chain starts with
                // Zitadel's and an API's providers can only follow it: the firewall uses
                // tera's own chain instead.
                'provider' => 'tera_users',
            ],
        ],
        'providers' => [
            'land_api_key' => [
                'entity' => [
                    'class' => 'App\Entity\LandApiKey',
                    'property' => 'jti',
                ],
            ],
            'person_api_key' => [
                'entity' => [
                    'class' => 'App\Entity\PersonApiKey',
                    'property' => 'jti',
                ],
            ],
            'tera_users' => [
                'chain' => [
                    'providers' => [
                        'land_api_key',
                        'person_api_key',
                        'zitadel_user_provider',
                    ],
                ],
            ],
        ],
    ]);
};
