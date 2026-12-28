<?php

declare(strict_types=1);

use App\Security\JWT\JWTDecoder;
use App\Security\JWT\JWTEncoder;
use App\Security\Service\BlameableActorProvider;
use Aws\S3\S3Client;
use Doctrine\ORM\Events;
use Gedmo\Blameable\BlameableListener;
use Gedmo\Mapping\Driver\AttributeReader;
use Lychen\FloraApiSdk\Generated\Client as FloraClient;
use Lychen\UtilModel\Timestampable\TimestampableListener;
use Psr\Clock\ClockInterface;
use Stripe\StripeClient;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $parameters = $containerConfigurator->parameters();

    // The API's domain: lychen/config names its RabbitMQ queue and routing keys
    // (`tera.events`, `tera.internal.message.v1`) after it.
    $parameters->set('lychen.service', 'tera');

    $parameters->set('uploads_base_url', 'https://%env(AWS_S3_BUCKET_NAME)%.s3.amazonaws.com/');

    $services = $containerConfigurator->services();

    $services->defaults()
        ->autoconfigure()
        ->autowire()
        ->bind('$zitadelProjectId', '%env(ZITADEL_PROJECT_ID)%');

    $services->load('App\\', __DIR__.'/../src/*')
        ->exclude([
            __DIR__.'/../src/{Api/Resource,DependencyInjection,Entity,Migrations,Tests,Kernel.php}',
        ]);

    $services->set(JWTDecoder::class)
        ->arg('$algorithm', '%env(JWT_ALGORITHM)%')
        ->arg('$secret', '%env(JWT_SECRET)%');

    $services->set(JWTEncoder::class)
        ->arg('$algorithm', '%env(JWT_ALGORITHM)%')
        ->arg('$secret', '%env(JWT_SECRET)%');

    $services->set(S3Client::class)
        ->args([
            [
                'credentials' => [
                    'key' => '%env(AWS_S3_ACCESS_ID)%',
                    'secret' => '%env(AWS_S3_ACCESS_SECRET)%',
                ],
                'region' => '%env(AWS_S3_REGION)%',
                'version' => '2006-03-01',
            ],
        ]);

    // Sets the createdAt and updatedAt of lychen/model's traits. Gedmo's extensions do nothing
    // until their listener is registered, and createdAt is NOT NULL: without this one, every
    // insert fails.
    $services->set(TimestampableListener::class)
        ->call('setAnnotationReader', [inline_service(AttributeReader::class)])
        ->call('setClock', [service(ClockInterface::class)])
        ->tag('doctrine.event_listener', ['event' => Events::loadClassMetadata])
        ->tag('doctrine.event_listener', ['event' => Events::prePersist])
        ->tag('doctrine.event_listener', ['event' => Events::onFlush]);

    // Gedmo's extensions do nothing until their listener is registered. Blameable's is Gedmo's
    // own, Loggable's is App\Doctrine\Listener\LoggableListener.
    $services->set(BlameableListener::class)
        ->call('setAnnotationReader', [inline_service(AttributeReader::class)])
        ->call('setActorProvider', [service(BlameableActorProvider::class)])
        ->tag('doctrine.event_listener', ['event' => Events::loadClassMetadata])
        ->tag('doctrine.event_listener', ['event' => Events::prePersist])
        ->tag('doctrine.event_listener', ['event' => Events::onFlush]);

    // Flora's PHP SDK (lychen/flora-api-sdk), on the `flora.client` scoped client
    // (framework.php): its base URI is FLORA_API_URL.
    $services->set(FloraClient::class)
        ->factory([FloraClient::class, 'create'])
        ->args([service('flora.client')]);

    $services->set(StripeClient::class)
        ->args([
            [
                'api_key' => '%env(STRIPE_SECRET_KEY)%',
            ],
        ]);

    $services->set('common.collection_land_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['land' => null])
        ->tag('api_platform.filter');

    $services->set('common.collection_state_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['state' => null])
        ->tag('api_platform.filter');

    $services->set('land_harvest_entry.order_filter')
        ->parent('api_platform.doctrine.orm.order_filter')
        ->arg('$orderParameterName', 'order')
        ->arg('$properties', ['createdAt' => null, 'harvestedAt' => null, 'updatedAt' => null, 'weight' => null])
        ->tag('api_platform.filter');

    $services->set('land_member_invitation.state_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['state' => null])
        ->tag('api_platform.filter');

    $services->set('land_proposal.order_filter')
        ->parent('api_platform.doctrine.orm.order_filter')
        ->arg('$orderParameterName', 'order')
        ->arg('$properties', ['archivedAt' => null, 'createdAt' => null, 'expirationDate' => null, 'publishedAt' => null, 'updatedAt' => null])
        ->tag('api_platform.filter');

    $services->set('land_proposal.preferred_interaction_mode_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['preferredInteractionMode' => null])
        ->tag('api_platform.filter');

    $services->set('land_request.order_filter')
        ->parent('api_platform.doctrine.orm.order_filter')
        ->arg('$orderParameterName', 'order')
        ->arg('$properties', ['archivedAt' => null, 'createdAt' => null, 'expirationDate' => null, 'publishedAt' => null, 'updatedAt' => null])
        ->tag('api_platform.filter');

    $services->set('land_request.state_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['state' => null])
        ->tag('api_platform.filter');

    $services->set('land_role.order_filter')
        ->parent('api_platform.doctrine.orm.order_filter')
        ->arg('$orderParameterName', 'order')
        ->arg('$properties', ['position' => null])
        ->tag('api_platform.filter');

    $services->set('land_task.order_filter')
        ->parent('api_platform.doctrine.orm.order_filter')
        ->arg('$orderParameterName', 'order')
        ->arg('$properties', ['dueDate' => null])
        ->tag('api_platform.filter');

    $services->set('land_task.state_filter')
        ->parent('api_platform.doctrine.orm.search_filter')
        ->arg('$properties', ['state' => null])
        ->tag('api_platform.filter');
};
