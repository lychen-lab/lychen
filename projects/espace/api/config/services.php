<?php

declare(strict_types=1);

use App\Geocoding\ApiAdresseGeocoder;
use App\Geocoding\Geocoder;
use App\Tests\Utils\StubGeocoder;
use Doctrine\ORM\Events;
use Gedmo\Mapping\Driver\AttributeReader;
use Lychen\UtilModel\Timestampable\TimestampableListener;
use Psr\Clock\ClockInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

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

    // Sets the createdAt and updatedAt of lychen/model's traits. Gedmo's extensions do nothing
    // until their listener is registered, and createdAt is NOT NULL: without this one, every
    // insert fails.
    $services->set(TimestampableListener::class)
        ->call('setAnnotationReader', [inline_service(AttributeReader::class)])
        ->call('setClock', [service(ClockInterface::class)])
        ->tag('doctrine.event_listener', ['event' => Events::loadClassMetadata])
        ->tag('doctrine.event_listener', ['event' => Events::prePersist])
        ->tag('doctrine.event_listener', ['event' => Events::onFlush]);
};
