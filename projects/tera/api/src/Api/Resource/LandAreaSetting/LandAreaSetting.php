<?php

namespace App\Api\Resource\LandAreaSetting;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandAreaSetting\Dto\LandAreaSettingPatch;
use App\Api\Security\Subject;
use App\Entity\LandAreaSetting as LandAreaSettingEntity;
use App\Security\Voter\LandAreaSettingVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The settings of a land area, created with it (LandArea::$landAreaSetting).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandAreaSettingEntity::class),
)]
#[Get(security: "is_granted('".LandAreaSettingVoter::GET."', ".Subject::ENTITY.')')]
#[Patch(input: LandAreaSettingPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandAreaSettingVoter::PATCH."', ".Subject::ENTITY.')')]
#[Map(source: LandAreaSettingEntity::class)]
final class LandAreaSetting
{
    use UuidIdentifierProperty;

    #[Map(source: 'landArea', transform: RelationToUuid::class)]
    public ?Uuid $landArea = null;

    public ?bool $rotationActivated = null;
}
