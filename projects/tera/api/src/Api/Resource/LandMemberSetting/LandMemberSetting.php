<?php

namespace App\Api\Resource\LandMemberSetting;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandMemberSetting\Dto\LandMemberSettingPatch;
use App\Api\Security\Subject;
use App\Entity\LandMemberSetting as LandMemberSettingEntity;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A member's own settings for a land, created with the membership: only that member reads and
 * changes them.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandMemberSettingEntity::class),
)]
#[Get(security: Subject::ENTITY.'.getLandMember().getPerson() == user')]
#[Patch(input: LandMemberSettingPatch::class, collectDenormalizationErrors: true, security: Subject::ENTITY.'.getLandMember().getPerson() == user')]
#[Map(source: LandMemberSettingEntity::class)]
final class LandMemberSetting
{
    use UuidIdentifierProperty;

    public ?bool $emailNotificationActivated = null;
}
