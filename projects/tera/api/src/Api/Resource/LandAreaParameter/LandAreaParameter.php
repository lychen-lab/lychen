<?php

namespace App\Api\Resource\LandAreaParameter;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Api\Resource\LandAreaParameter\Dto\LandAreaParameterPatch;
use App\Api\Security\Subject;
use App\Entity\LandAreaParameter as LandAreaParameterEntity;
use App\Security\Voter\LandAreaParameterVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * The physical parameters of a land area, created with it (LandArea::$landAreaParameter).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandAreaParameterEntity::class),
)]
#[Get(security: "is_granted('".LandAreaParameterVoter::GET."', ".Subject::ENTITY.')')]
#[Patch(input: LandAreaParameterPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandAreaParameterVoter::PATCH."', ".Subject::ENTITY.')')]
#[Map(source: LandAreaParameterEntity::class)]
final class LandAreaParameter
{
    use UuidIdentifierProperty;

    #[Map(source: 'landArea', transform: RelationToUuid::class)]
    public ?Uuid $landArea = null;

    public ?bool $aboveGround = null;

    public ?int $width = null;

    public ?int $length = null;
}
