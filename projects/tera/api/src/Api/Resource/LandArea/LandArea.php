<?php

namespace App\Api\Resource\LandArea;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandArea\Dto\LandAreaPatch;
use App\Api\Resource\LandArea\Dto\LandAreaPost;
use App\Api\Security\Subject;
use App\Entity\LandArea as LandAreaEntity;
use App\Filter\LandFilter;
use App\Security\Voter\LandAreaVoter;
use App\Workflow\LandArea\LandAreaWorkflowPlace;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * An area of a land (a bed, a plot...), with its own settings and parameters.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandAreaEntity::class),
)]
#[Get(security: "is_granted('".LandAreaVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandAreaVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[Post(input: LandAreaPost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandAreaVoter::POST."', object)")]
#[Patch(input: LandAreaPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandAreaVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandAreaVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandAreaEntity::class)]
final class LandArea
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandAreaWorkflowPlace::PLACES])]
    public ?string $state = null;

    public ?string $name = null;

    public ?string $description = null;

    public ?string $kind = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'landAreaSetting', transform: RelationToUuid::class)]
    public ?Uuid $landAreaSetting = null;

    #[Map(source: 'landAreaParameter', transform: RelationToUuid::class)]
    public ?Uuid $landAreaParameter = null;

    #[Map(source: 'landGreenhouse', transform: RelationToUuid::class)]
    public ?Uuid $landGreenhouse = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landTasks', transform: RelationToUuid::class)]
    public array $landTasks = [];

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landCultivationPlans', transform: RelationToUuid::class)]
    public array $landCultivationPlans = [];
}
