<?php

namespace App\Api\Resource\LandHarvestEntry;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandHarvestEntry\Dto\LandHarvestEntryPatch;
use App\Api\Resource\LandHarvestEntry\Dto\LandHarvestEntryPost;
use App\Api\Security\Subject;
use App\Constant\HarvestQuality;
use App\Entity\LandHarvestEntry as LandHarvestEntryEntity;
use App\Filter\LandFilter;
use App\Security\Voter\LandHarvestEntryVoter;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A harvest on a land: how much of a plant of Flora's catalogue (`plantId`), when, how good.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandHarvestEntryEntity::class),
)]
#[Get(security: "is_granted('".LandHarvestEntryVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandHarvestEntryVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
        'order[:property]' => new QueryParameter(filter: 'land_harvest_entry.order_filter'),
    ],
)]
#[Post(input: LandHarvestEntryPost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandHarvestEntryVoter::POST."', object)")]
#[Patch(input: LandHarvestEntryPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandHarvestEntryVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandHarvestEntryVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandHarvestEntryEntity::class)]
final class LandHarvestEntry
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    /**
     * In grams.
     */
    public ?int $weight = null;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $notes = null;

    public ?\DateTimeImmutable $harvestedAt = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => HarvestQuality::ALL, 'example' => HarvestQuality::GOOD])]
    public ?string $quality = null;

    /**
     * The uuid of the plant in Flora's catalogue.
     */
    public ?Uuid $plantId = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;
}
