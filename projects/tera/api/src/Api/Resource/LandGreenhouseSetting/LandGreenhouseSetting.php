<?php

namespace App\Api\Resource\LandGreenhouseSetting;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandGreenhouseSetting\Dto\LandGreenhouseSettingPatch;
use App\Api\Security\Subject;
use App\Entity\LandGreenhouseSetting as LandGreenhouseSettingEntity;
use App\Security\Voter\LandGreenhouseSettingVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The settings of a greenhouse, created with it (LandGreenhouse::$landGreenhouseSetting). It has
 * no field of its own yet.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandGreenhouseSettingEntity::class),
)]
#[Get(security: "is_granted('".LandGreenhouseSettingVoter::GET."', ".Subject::ENTITY.')')]
#[Patch(input: LandGreenhouseSettingPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandGreenhouseSettingVoter::PATCH."', ".Subject::ENTITY.')')]
#[Map(source: LandGreenhouseSettingEntity::class)]
final class LandGreenhouseSetting
{
    use UuidIdentifierProperty;

    #[Map(source: 'landGreenhouse', transform: RelationToUuid::class)]
    public ?Uuid $landGreenhouse = null;
}
