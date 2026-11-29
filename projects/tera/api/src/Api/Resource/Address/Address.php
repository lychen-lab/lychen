<?php

namespace App\Api\Resource\Address;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\Address\Dto\AddressPatch;
use App\Api\Resource\Address\Dto\AddressPost;
use App\Entity\Address as AddressEntity;
use Lychen\Api\Trait\CreatedAtTrait;
use Lychen\Api\Trait\UpdatedAtTrait;
use Lychen\Api\Trait\UuidIdentifierTrait;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A postal address (a land's, Land::$address).
 *
 * Its operations have no security yet, as before this resource was kept apart from its entity.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AddressEntity::class),
)]
#[Get]
#[GetCollection]
#[Post(input: AddressPost::class, collectDenormalizationErrors: true)]
#[Patch(input: AddressPatch::class, collectDenormalizationErrors: true)]
#[Delete(map: false)]
#[Map(source: AddressEntity::class)]
final class Address
{
    use UuidIdentifierTrait;
    use CreatedAtTrait;
    use UpdatedAtTrait;

    public ?string $streetLine = null;

    public ?string $postalCode = null;

    public ?string $city = null;

    /**
     * ISO 3166-1 alpha-2.
     */
    public ?string $countryCode = null;
}
