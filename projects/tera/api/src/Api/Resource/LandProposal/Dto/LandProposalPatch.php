<?php

namespace App\Api\Resource\LandProposal\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Constant\LandSharingCondition;
use App\Constant\Orientation;
use App\Constant\SoilType;
use App\Entity\LandProposal;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_proposals/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandProposal::class)]
final class LandProposalPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $title;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $description;

    #[Assert\Choice(choices: SoilType::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => SoilType::ALL])]
    public string $soilType;

    #[Assert\Choice(choices: Orientation::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => Orientation::ALL])]
    public string $orientation;

    public bool $hasParking;

    public bool $hasTools;

    public bool $hasShed;

    public bool $hasWaterPoint;

    public bool $hasIndependentAccess;

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $gardenState;

    #[Assert\Choice(choices: LandInteractionMode::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public string $preferredInteractionMode;

    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $gardeningLevel;

    #[Assert\Choice(choices: GardeningLevel::ALL)]
    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public string $lookingForGardenerLevel;

    public int $gardenTotalSurface;

    public bool $foodSecurityParticipation;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandSharingCondition::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions;
}
