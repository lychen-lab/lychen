<?php

declare(strict_types=1);

use App\Geocoding\ApiAdresseGeocoder;
use App\Geocoding\Geocoder;
use App\Tests\Utils\StubGeocoder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $parameters = $containerConfigurator->parameters();

    // The API's domain: lychen/config names its RabbitMQ queue and routing keys
    // (`espace.events`, `espace.internal.message.v1`) and its Mercure issuer after it.
    $parameters->set('lychen.service', 'espace');

    $services = $containerConfigurator->services();

    $services->defaults()
        ->autoconfigure()
        ->autowire();

    $services->load('App\\', __DIR__.'/../src/*')
        ->exclude([
            __DIR__.'/../src/{DependencyInjection,Entity,Migrations,Tests,Kernel.php}',
        ]);

    $services->alias(Geocoder::class, ApiAdresseGeocoder::class);

    // The tests never call the geocoding service: a few known postal codes stand for it.
    if ('test' === $containerConfigurator->env()) {
        $services->set(StubGeocoder::class);
        $services->alias(Geocoder::class, StubGeocoder::class);
    }
};
