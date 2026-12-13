<?php

namespace App\Api\Resource\LandGreenhouseParameter;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandGreenhouseParameter\Dto\LandGreenhouseParameterPatch;
use App\Api\Security\Subject;
use App\Entity\LandGreenhouseParameter as LandGreenhouseParameterEntity;
use App\Security\Voter\LandGreenhouseParameterVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The parameters of a greenhouse, created with it (LandGreenhouse::$landGreenhouseParameter). It has
 * no field of its own yet.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandGreenhouseParameterEntity::class),
)]
#[Get(security: "is_granted('".LandGreenhouseParameterVoter::GET."', ".Subject::ENTITY.')')]
#[Patch(input: LandGreenhouseParameterPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandGreenhouseParameterVoter::PATCH."', ".Subject::ENTITY.')')]
#[Map(source: LandGreenhouseParameterEntity::class)]
final class LandGreenhouseParameter
{
    use UuidIdentifierProperty;

    #[Map(source: 'landGreenhouse', transform: RelationToUuid::class)]
    public ?Uuid $landGreenhouse = null;
}
