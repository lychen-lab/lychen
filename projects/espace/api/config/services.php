<?php

declare(strict_types=1);

use App\Geocoding\ApiAdresseGeocoder;
use App\Geocoding\Geocoder;
use App\Storage\PhotoStorage;
use App\Storage\S3PhotoStorage;
use App\Tests\Utils\InMemoryPhotoStorage;
use App\Tests\Utils\StubGeocoder;
use AsyncAws\S3\S3Client;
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

    // The photos' bucket (S3PhotoStorage): `client` from the API's network, `presigner` with the
    // address the browser sees, which the signed URLs carry.
    foreach (['espace.s3.client' => '%env(S3_ENDPOINT)%', 'espace.s3.presigner' => '%env(S3_PUBLIC_ENDPOINT)%'] as $id => $endpoint) {
        $services->set($id, S3Client::class)->args([[
            'endpoint' => $endpoint,
            'region' => '%env(S3_REGION)%',
            'accessKeyId' => '%env(S3_ACCESS_KEY)%',
            'accessKeySecret' => '%env(S3_SECRET_KEY)%',
            'pathStyleEndpoint' => 'true',
        ]]);
    }
    $services->alias(PhotoStorage::class, S3PhotoStorage::class);

    // The tests call no outside service: a few known postal codes stand for the geocoder, an
    // array for the photos' bucket.
    if ('test' === $containerConfigurator->env()) {
        $services->set(StubGeocoder::class);
        $services->alias(Geocoder::class, StubGeocoder::class);
        $services->set(InMemoryPhotoStorage::class);
        $services->alias(PhotoStorage::class, InMemoryPhotoStorage::class);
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
