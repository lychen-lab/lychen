<?php

namespace App\Api\Resource\LandGreenhouse;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandGreenhouse\Dto\LandGreenhousePatch;
use App\Api\Resource\LandGreenhouse\Dto\LandGreenhousePost;
use App\Api\Security\Subject;
use App\Entity\LandGreenhouse as LandGreenhouseEntity;
use App\Filter\LandFilter;
use App\Security\Voter\LandGreenhouseVoter;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A greenhouse of a land, holding some of its areas.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandGreenhouseEntity::class),
)]
#[Get(security: "is_granted('".LandGreenhouseVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandGreenhouseVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[Post(input: LandGreenhousePost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandGreenhouseVoter::POST."', object)")]
#[Patch(input: LandGreenhousePatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandGreenhouseVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandGreenhouseVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandGreenhouseEntity::class)]
final class LandGreenhouse
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    public ?\DateTimeInterface $constructionDate = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'landGreenhouseParameter', transform: RelationToUuid::class)]
    public ?Uuid $landGreenhouseParameter = null;

    #[Map(source: 'landGreenhouseSetting', transform: RelationToUuid::class)]
    public ?Uuid $landGreenhouseSetting = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landAreas', transform: RelationToUuid::class)]
    public array $landAreas = [];
}
