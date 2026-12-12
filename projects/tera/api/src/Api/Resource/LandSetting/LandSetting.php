<?php

namespace App\Api\Resource\LandSetting;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandSetting\Dto\LandSettingPatch;
use App\Api\Security\Subject;
use App\Entity\LandSetting as LandSettingEntity;
use App\Security\Voter\LandSettingVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The settings of a land, created with it (one per land, Land::$landSetting).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandSettingEntity::class),
)]
#[Get(security: "is_granted('".LandSettingVoter::GET."', ".Subject::ENTITY.')')]
#[Patch(input: LandSettingPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandSettingVoter::PATCH."', ".Subject::ENTITY.')')]
#[Map(source: LandSettingEntity::class)]
final class LandSetting
{
    use UuidIdentifierProperty;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    public ?bool $lookingForMember = null;
}
