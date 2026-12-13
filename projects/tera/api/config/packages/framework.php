<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/framework.php');

    $containerConfigurator->extension('framework', [
        'http_client' => [
            'scoped_clients' => [
                'flora.client' => [
                    'base_uri' => '%env(FLORA_API_URL)%',
                    'headers' => [
                        'Content-Type' => 'application/ld+json',
                    ],
                ],
            ],
        ],
    ]);
};
