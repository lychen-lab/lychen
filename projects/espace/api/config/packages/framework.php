<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/framework.php');

    // The outside services. The geocoder of the listings (ApiAdresseGeocoder): a listing
    // is saved without coordinates rather than kept waiting.
    $containerConfigurator->extension('framework', [
        'http_client' => [
            'scoped_clients' => [
                'geocoder.client' => [
                    'base_uri' => '%env(GEOCODER_URL)%',
                    'timeout' => 3,
                ],
                // Temporal's HTTP API, through which the API starts and signals the
                // workflows (HttpTemporalClient).
                'temporal.client' => [
                    'base_uri' => '%env(TEMPORAL_HTTP_URL)%',
                    'timeout' => 5,
                ],
                // Novu, which the activities notify through (NovuNotifier).
                'novu.client' => [
                    'base_uri' => '%env(NOVU_API_URL)%',
                    'timeout' => 10,
                ],
            ],
        ],
    ]);
};
