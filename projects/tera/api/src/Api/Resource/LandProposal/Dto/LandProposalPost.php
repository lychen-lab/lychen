<?php

namespace App\Api\Resource\LandProposal\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Constant\LandSharingCondition;
use App\Constant\Orientation;
use App\Constant\SoilType;
use App\Entity\LandProposal;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_proposals: a draft of the land.
 */
#[Map(target: LandProposal::class)]
final class LandProposalPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $title;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $description = null;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: SoilType::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => SoilType::ALL])]
    public string $soilType;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: Orientation::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => Orientation::ALL])]
    public string $orientation;

    public bool $hasParking = false;

    public bool $hasTools = false;

    public bool $hasShed = false;

    public bool $hasWaterPoint = false;

    public bool $hasIndependentAccess = false;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $gardenState;

    #[Assert\Choice(choices: LandInteractionMode::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public string $preferredInteractionMode = LandInteractionMode::NO_PREFERENCE;

    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $gardeningLevel = GardeningLevel::BEGINNER;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $lookingForGardenerLevel;

    #[Assert\NotNull]
    public int $gardenTotalSurface;

    public bool $foodSecurityParticipation = false;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandSharingCondition::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions = null;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
