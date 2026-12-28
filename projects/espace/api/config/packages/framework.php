<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/framework.php');

    // The geocoder of the listings (ApiAdresseGeocoder): a listing is saved without
    // coordinates rather than kept waiting.
    $containerConfigurator->extension('framework', [
        'http_client' => [
            'scoped_clients' => [
                'geocoder.client' => [
                    'base_uri' => '%env(GEOCODER_URL)%',
                    'timeout' => 3,
                ],
            ],
        ],
    ]);
};
