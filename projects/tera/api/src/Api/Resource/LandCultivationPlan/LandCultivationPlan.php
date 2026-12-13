<?php

namespace App\Api\Resource\LandCultivationPlan;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandCultivationPlan\Dto\LandCultivationPlanPatch;
use App\Api\Resource\LandCultivationPlan\Dto\LandCultivationPlanPost;
use App\Api\Security\Subject;
use App\Entity\LandCultivationPlan as LandCultivationPlanEntity;
use App\Filter\LandFilter;
use App\Security\Voter\LandCultivationPlanVoter;
use App\Workflow\LandCultivationPlan\LandCultivationPlanWorkflowPlace;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The plan of a cultivation on a land, possibly in one of its areas: when it is sown, planted
 * and harvested, expected and actual.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandCultivationPlanEntity::class),
)]
#[Get(security: "is_granted('".LandCultivationPlanVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandCultivationPlanVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[Post(input: LandCultivationPlanPost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandCultivationPlanVoter::POST."', object)")]
#[Patch(input: LandCultivationPlanPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandCultivationPlanVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandCultivationPlanVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandCultivationPlanEntity::class)]
final class LandCultivationPlan
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandCultivationPlanWorkflowPlace::PLACES])]
    public ?string $state = null;

    public ?\DateTimeInterface $startDate = null;

    public ?\DateTimeInterface $endDate = null;

    public ?\DateTimeInterface $expectedSowingDate = null;

    public ?\DateTimeInterface $sowingDate = null;

    public ?\DateTimeInterface $expectedPlantingDate = null;

    public ?\DateTimeInterface $plantingDate = null;

    public ?\DateTimeInterface $expectedHarvestingDate = null;

    public ?\DateTimeInterface $harvestingDate = null;

    public ?\DateTimeInterface $forecastedEndDate = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'landArea', transform: RelationToUuid::class)]
    public ?Uuid $landArea = null;
}
